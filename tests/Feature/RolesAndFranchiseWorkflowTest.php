<?php

namespace Tests\Feature;

use App\Models\Centre;
use App\Models\District;
use App\Models\FranchiseApplication;
use App\Models\State;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RolesAndFranchiseWorkflowTest extends TestCase
{
    use DatabaseTransactions;

    public function test_all_seven_panels_and_login_landings_work_with_strict_permissions(): void
    {
        $state = State::firstOrCreate(['name' => 'Delhi'], ['name' => 'Delhi', 'code' => 'DL', 'status' => true]);
        $district = District::create(['state_id' => $state->id, 'name' => 'New Delhi', 'status' => true]);

        $centre = Centre::create([
            'centre_code'      => 'BSN-DL901',
            'centre_name'      => 'Test Academy Delhi',
            'director_name'    => 'Ramesh Kumar',
            'email'            => 'academy901@bharatskillnova.com',
            'mobile'           => '9876500901',
            'state_id'         => $state->id,
            'district_id'      => $district->id,
            'city'             => 'Delhi',
            'address'          => 'Sector 10',
            'pincode'          => '110001',
            'affiliation_date' => now()->toDateString(),
            'valid_upto'       => now()->addYear()->toDateString(),
            'status'           => 'active',
        ]);

        $password = 'Secret@123';
        $roles = [
            'super_admin'     => '/admin/dashboard',
            'franchise_owner' => '/franchise-owner/dashboard',
            'centre'          => '/centre/dashboard',
            'staff'           => '/faculty/dashboard',
            'exam_controller' => '/exam-controller/dashboard',
            'support'         => '/support-desk/dashboard',
            'student'         => '/student/dashboard',
        ];

        $users = [];
        $suffix = uniqid();
        foreach ($roles as $role => $expectedLanding) {
            $users[$role] = User::factory()->create([
                'email'     => "{$role}.{$suffix}@bharatskillnova.com",
                'password'  => Hash::make($password),
                'role'      => $role,
                'centre_id' => in_array($role, ['franchise_owner', 'centre', 'staff']) ? $centre->id : null,
                'is_active' => true,
            ]);

            if ($role !== 'student') {
                $loginResp = $this->post('/login', [
                    'email'    => $users[$role]->email,
                    'password' => $password,
                ]);
                $loginResp->assertRedirect($expectedLanding);
                $this->post('/logout');
            }
        }

        // Verify each panel renders 200 OK
        $this->actingAs($users['super_admin'])->get('/admin/dashboard')->assertStatus(200);
        $this->actingAs($users['franchise_owner'])->get('/franchise-owner/dashboard')->assertStatus(200)->assertSee('FRANCHISE OWNER PANEL');
        $this->actingAs($users['centre'])->get('/centre/dashboard')->assertStatus(200);
        $this->actingAs($users['staff'])->get('/faculty/dashboard')->assertStatus(200)->assertSee('FACULTY & TEACHER PANEL');
        $this->actingAs($users['exam_controller'])->get('/exam-controller/dashboard')->assertStatus(200)->assertSee('EXAMINATION CONTROLLER PANEL');
        $this->actingAs($users['support'])->get('/support-desk/dashboard')->assertStatus(200)->assertSee('SUPPORT & VERIFICATION PANEL');

        // Strict server-side 403 enforcement checks
        $this->actingAs($users['exam_controller'])->get('/admin/exams')->assertStatus(200);
        $this->actingAs($users['exam_controller'])->get('/admin/users')->assertStatus(403);
        $this->actingAs($users['exam_controller'])->get('/admin/fees')->assertStatus(403);

        $this->actingAs($users['support'])->get('/admin/support')->assertStatus(200);
        $this->actingAs($users['support'])->get('/admin/users')->assertStatus(403);
        $this->actingAs($users['support'])->get('/admin/exams')->assertStatus(403);

        $this->actingAs($users['franchise_owner'])->get('/admin/users')->assertStatus(403);
        $this->actingAs($users['student'])->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($users['student'])->get('/centre/dashboard')->assertStatus(403);
    }

    public function test_franchise_approved_and_missing_document_workflows_and_idempotency(): void
    {
        Storage::fake('public');

        $state = State::firstOrCreate(['name' => 'Maharashtra'], ['name' => 'Maharashtra', 'code' => 'MH', 'status' => true]);
        $district = District::create(['state_id' => $state->id, 'name' => 'Pune', 'status' => true]);

        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        // CASE 1: Approved Application + Full Workflow + Repeated Approval Idempotency
        $app1 = FranchiseApplication::create([
            'application_no'   => 'FR-2026-APP001',
            'applicant_name'   => 'Anita Deshmukh',
            'centre_name'      => 'SkillNova Pune Academy',
            'mobile'           => '9822011223',
            'email'            => 'pune@bharatskillnova.com',
            'state_id'         => $state->id,
            'district_id'      => $district->id,
            'city'             => 'Pune',
            'address'          => 'FC Road',
            'qualification'    => 'MCA',
            'computers_count'  => 15,
            'carpet_area_sqft' => 600,
            'status'           => 'pending',
            'workflow_stage'   => 'applied',
        ]);

        $this->actingAs($superAdmin)->post("/admin/centres/applications/{$app1->id}/approve")
            ->assertRedirect();

        $app1->refresh();
        $this->assertEquals('approved', $app1->status);
        $this->assertEquals('account_created', $app1->workflow_stage);
        $this->assertNotNull($app1->centre_id);

        $centreCountBefore = Centre::where('email', 'pune@bharatskillnova.com')->count();
        $userCountBefore = User::where('email', 'pune@bharatskillnova.com')->count();

        // Repeat approval MUST NOT create duplicate Centre or User
        $this->actingAs($superAdmin)->post("/admin/centres/applications/{$app1->id}/approve")
            ->assertRedirect();

        $this->assertEquals($centreCountBefore, Centre::where('email', 'pune@bharatskillnova.com')->count());
        $this->assertEquals($userCountBefore, User::where('email', 'pune@bharatskillnova.com')->count());

        // Advance stages: agreement -> fee -> training -> activation
        $this->actingAs($superAdmin)->post("/admin/centres/applications/{$app1->id}/advance-stage", ['stage' => 'agreement_signed'])->assertRedirect();
        $this->actingAs($superAdmin)->post("/admin/centres/applications/{$app1->id}/advance-stage", ['stage' => 'fee_recorded', 'franchise_fee_amount' => 25000])->assertRedirect();
        $this->actingAs($superAdmin)->post("/admin/centres/applications/{$app1->id}/advance-stage", ['stage' => 'training_completed'])->assertRedirect();
        $this->actingAs($superAdmin)->post("/admin/centres/applications/{$app1->id}/advance-stage", ['stage' => 'activated'])->assertRedirect();

        $app1->refresh();
        $this->assertEquals('activated', $app1->workflow_stage);
        $this->assertNotNull($app1->activated_at);

        // CASE 2: Missing-Document Request -> Public Status Check -> Document Re-upload
        $app2 = FranchiseApplication::create([
            'application_no'   => 'FR-2026-MISS02',
            'applicant_name'   => 'Vikram Singh',
            'centre_name'      => 'SkillNova Jaipur',
            'mobile'           => '9829011224',
            'email'            => 'jaipur@bharatskillnova.com',
            'state_id'         => $state->id,
            'district_id'      => $district->id,
            'city'             => 'Jaipur',
            'address'          => 'MI Road',
            'qualification'    => 'B.Tech',
            'computers_count'  => 10,
            'carpet_area_sqft' => 450,
            'status'           => 'pending',
            'workflow_stage'   => 'applied',
        ]);

        $this->actingAs($superAdmin)->post("/admin/centres/applications/{$app2->id}/missing-documents", [
            'missing_documents_note' => 'Please upload Rent Agreement & Lab Photos.',
        ])->assertRedirect();

        $statusResp = $this->post('/franchise-status', ['search_query' => 'FR-2026-MISS02']);
        $statusResp->assertStatus(200);
        $statusResp->assertSee('Action Required — Missing Documents');
        $statusResp->assertSee('Please upload Rent Agreement');

        $uploadResp = $this->post('/franchise-status/FR-2026-MISS02/upload-missing', [
            'documents' => [UploadedFile::fake()->create('rent_agreement.pdf', 120, 'application/pdf')],
        ]);
        $uploadResp->assertStatus(200);

        $app2->refresh();
        $this->assertEquals('documents_uploaded', $app2->workflow_stage);
        $this->assertNotEmpty($app2->documents_json);
    }
}
