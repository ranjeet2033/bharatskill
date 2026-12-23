<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BharatSkillNovaTest extends TestCase
{
    use DatabaseTransactions;

    public function test_public_homepage_displays_bharat_skillnova_branding(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('BHARAT');
        $response->assertSee('Empowering Academies.');
        $response->assertSee('Apply for Franchise');
    }

    public function test_study_portal_displays_guest_login_without_registration(): void
    {
        $response = $this->get('/mock-tests');
        $response->assertStatus(200);
        $response->assertSee('Study Smarter with');
        $response->assertSee('Continue as Guest Login');
        $response->assertSee('Login / Register to Unlock');
    }

    public function test_dpdp_and_policy_pages_load_successfully(): void
    {
        foreach ([
            '/cookie-policy',
            '/data-protection-policy',
            '/disclaimer',
            '/grievance-redressal',
            '/data-deletion-request',
            '/faqs',
            '/news-announcements',
        ] as $url) {
            $this->get($url)->assertStatus(200);
        }
    }

    public function test_admin_dashboard_renders_schoolmanagement_layout(): void
    {
        $admin = User::factory()->create([
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('PLATFORM CONSOLE');
        $response->assertSee('Platform Hub');
        $response->assertSee('bsn-admin.css');
    }

    public function test_new_roles_are_recognized_on_user_model(): void
    {
        $franchiseOwner = new User(['role' => 'franchise_owner']);
        $examController = new User(['role' => 'exam_controller']);
        $support = new User(['role' => 'support']);

        $this->assertTrue($franchiseOwner->isFranchiseOwner());
        $this->assertTrue($franchiseOwner->isCentre());
        $this->assertTrue($examController->isExamController());
        $this->assertTrue($support->isSupport());
    }
}
