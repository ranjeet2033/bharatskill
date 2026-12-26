<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AuthorityLiveSaveTest extends TestCase
{
    use DatabaseTransactions;

    public function test_authority_management_save_reflects_on_certificate(): void
    {
        $admin = User::where('role', 'super_admin')->first() ?? User::where('role', 'admin')->first();
        $this->assertNotNull($admin);

        $res = $this->actingAs($admin)->post('/admin/authority-management', [
            'staff_signatory_name'       => 'Anita Verma',
            'staff_position'             => 'Senior Academic Officer',
            'upper_admin_name'           => 'Dr. Meera',
            'upper_admin_position'       => 'Chief Exam Controller',
            'head_office_signatory_name' => 'Deepak Kumar',
            'head_office_position'       => 'Managing Director (H.O.)',
            'head_office_staff_name'     => 'HO Desk',
            'head_office_staff_position' => 'Verification Executive',
        ]);
        $res->assertStatus(302)->assertSessionHas('success');

        $cert = Certificate::first();
        if ($cert) {
            $certPage = $this->actingAs($admin)->get("/admin/certificates/{$cert->id}/print");
            $certPage->assertStatus(200);
            $certPage->assertSee('Senior Academic Officer', false);
            $certPage->assertSee('Chief Exam Controller', false);
            $certPage->assertSee('Managing Director (H.O.)', false);
        }
    }
}
