<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Centre;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\District;
use App\Models\Role;
use App\Models\Setting;
use App\Models\State;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class IdCardDesignApprovalTest extends TestCase
{
    use DatabaseTransactions;

    protected User $superAdmin;
    protected User $adminUser;
    protected User $studentUser;
    protected Student $student;

    protected function setUp(): void
    {
        parent::setUp();

        $superRole = Role::firstOrCreate(['name' => 'super_admin'], ['display_name' => 'Super Admin']);
        $adminRole = Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Administrator']);
        $studentRole = Role::firstOrCreate(['name' => 'student'], ['display_name' => 'Student']);

        $this->superAdmin = User::factory()->create([
            'email' => 'mgmt.super.' . uniqid() . '@bharatskillnova.com',
            'password' => Hash::make('Secret@123'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);
        $this->superAdmin->roles()->sync([$superRole->id]);

        $this->adminUser = User::factory()->create([
            'email' => 'staff.admin.' . uniqid() . '@bharatskillnova.com',
            'password' => Hash::make('Secret@123'),
            'role' => 'admin',
            'is_active' => true,
        ]);
        $this->adminUser->roles()->sync([$adminRole->id]);

        $state = State::first() ?? State::create(['name' => 'Delhi', 'code' => 'DL', 'status' => true]);
        $district = District::where('state_id', $state->id)->first()
            ?? District::create(['state_id' => $state->id, 'name' => 'New Delhi', 'status' => true]);

        $centre = Centre::factory()->create([
            'state_id' => $state->id,
            'district_id' => $district->id,
        ]);

        $cat = CourseCategory::first() ?? CourseCategory::create([
            'name' => 'Computer & IT',
            'slug' => 'computer-it-' . uniqid(),
            'status' => true,
        ]);
        $course = Course::factory()->create(['category_id' => $cat->id]);

        $this->studentUser = User::factory()->create([
            'email' => 'stu.id.' . uniqid() . '@bharatskillnova.com',
            'password' => Hash::make('Secret@123'),
            'role' => 'student',
            'centre_id' => $centre->id,
            'is_active' => true,
        ]);
        $this->studentUser->roles()->sync([$studentRole->id]);

        $this->student = Student::factory()->create([
            'centre_id' => $centre->id,
            'user_id' => $this->studentUser->id,
            'state_id' => $state->id,
            'district_id' => $district->id,
            'full_name' => 'Riya Verma',
        ]);

        Admission::create([
            'student_id' => $this->student->id,
            'centre_id' => $centre->id,
            'course_id' => $course->id,
            'admission_date' => now()->toDateString(),
            'course_fee' => 5000,
            'discount_amount' => 0,
            'net_fee' => 5000,
            'total_paid' => 5000,
            'status' => 'active',
        ]);
    }

    public function test_draft_id_card_design_does_not_publish_live_until_management_approves(): void
    {
        // Baseline published settings: Classic Navy & Olive
        Setting::set('id_card_published_theme', 'classic_olive', 'id_card');
        Setting::set('id_card_published_primary', '#0d2238', 'id_card');
        Setting::set('id_card_published_accent', '#8f9f1b', 'id_card');
        Setting::set('id_card_published_secondary', '#0d2238', 'id_card');
        Setting::set('id_card_published_layout', 'classic_wedge', 'id_card');

        // 1. Admin opens ID Card Design Studio
        $this->actingAs($this->adminUser)
            ->get(route('admin.id-card-design.index'))
            ->assertOk()
            ->assertSee('Student ID Card Design')
            ->assertSee('Draft Preview (Pending Approval)')
            ->assertSee('Currently Live Published');

        // 2. Admin saves a new Tricolour design as DRAFT
        $this->actingAs($this->adminUser)
            ->post(route('admin.id-card-design.draft'), [
                'theme' => 'tricolour_skillnova',
                'primary' => '#0B3D91',
                'accent' => '#FF8A00',
                'secondary' => '#0F9D58',
                'layout' => 'modern_tricolour',
                'header_label' => 'Approved SkillNova Credential',
            ])
            ->assertRedirect(route('admin.id-card-design.index'))
            ->assertSessionHas('success');

        $this->assertEquals('pending_approval', Setting::get('id_card_approval_status'));
        $this->assertEquals('#0B3D91', Setting::get('id_card_draft_primary'));

        // Live Student ID Card MUST still render the old published design (#0d2238 / classic_wedge), NOT the unapproved draft!
        $liveBeforeApproval = $this->actingAs($this->studentUser)->get(route('student.id-card'));
        $liveBeforeApproval->assertOk();
        $liveBeforeApproval->assertSee('<div class="id-print-canvas id-layout-classic_wedge"', false);
        $liveBeforeApproval->assertDontSee('<div class="id-print-canvas id-layout-modern_tricolour"', false);
        $liveBeforeApproval->assertDontSee('Approved SkillNova Credential');

        // 3. Non-super_admin cannot approve & publish
        $this->actingAs($this->adminUser)
            ->post(route('admin.id-card-design.approve'))
            ->assertForbidden();

        // 4. Management (Super Admin) approves & publishes live
        $this->actingAs($this->superAdmin)
            ->post(route('admin.id-card-design.approve'))
            ->assertRedirect(route('admin.id-card-design.index'))
            ->assertSessionHas('success');

        $this->assertEquals('approved', Setting::get('id_card_approval_status'));
        $this->assertEquals('#0B3D91', Setting::get('id_card_published_primary'));
        $this->assertEquals('modern_tricolour', Setting::get('id_card_published_layout'));

        // Live Student ID Card & Admin ID Card now render the Management-approved design!
        $liveAfterApproval = $this->actingAs($this->studentUser)->get(route('student.id-card'));
        $liveAfterApproval->assertOk();
        $liveAfterApproval->assertSee('<div class="id-print-canvas id-layout-modern_tricolour"', false);
        $liveAfterApproval->assertSee('#0B3D91');
        $liveAfterApproval->assertSee('Approved SkillNova Credential');

        $adminCard = $this->actingAs($this->superAdmin)->get(route('admin.students.id-card', $this->student->id));
        $adminCard->assertOk();
        $adminCard->assertSee('<div class="id-print-canvas id-layout-modern_tricolour"', false);
    }

    public function test_draft_can_be_reverted_back_to_published_design(): void
    {
        Setting::set('id_card_published_theme', 'classic_olive', 'id_card');
        Setting::set('id_card_published_primary', '#0d2238', 'id_card');
        Setting::set('id_card_published_accent', '#8f9f1b', 'id_card');
        Setting::set('id_card_published_secondary', '#0d2238', 'id_card');
        Setting::set('id_card_published_layout', 'classic_wedge', 'id_card');
        Setting::set('id_card_published_header_label', 'Authorized by: BHARAT SKILLNOVA', 'id_card');

        $this->actingAs($this->superAdmin)
            ->post(route('admin.id-card-design.draft'), [
                'theme' => 'royal_navy_gold',
                'primary' => '#0F2447',
                'accent' => '#D97706',
                'secondary' => '#1E40AF',
                'layout' => 'corporate_badge',
                'header_label' => 'Temporary Draft',
            ])
            ->assertRedirect();

        $this->actingAs($this->superAdmin)
            ->post(route('admin.id-card-design.revert'))
            ->assertRedirect();

        $this->assertEquals('approved', Setting::get('id_card_approval_status'));
        $this->assertEquals('#0d2238', Setting::get('id_card_draft_primary'));
        $this->assertEquals('classic_wedge', Setting::get('id_card_draft_layout'));
    }
}
