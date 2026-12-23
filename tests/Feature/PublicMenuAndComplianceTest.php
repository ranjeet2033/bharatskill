<?php

namespace Tests\Feature;

use App\Jobs\DispatchChannelNotificationJob;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicMenuAndComplianceTest extends TestCase
{
    use DatabaseTransactions;

    public function test_all_public_menu_and_submenu_routes_return_200(): void
    {
        $routes = [
            '/',
            '/about-us',
            '/mission',
            '/corporate-members',
            '/courses',
            '/student',
            '/admission-apply',
            '/admission-status',
            '/franchise',
            '/franchise-overview',
            '/franchise-models',
            '/franchise-eligibility',
            '/franchise-onboarding',
            '/franchise-faqs',
            '/franchise-status',
            '/search_centre',
            '/login',
            '/check-certificate-marksheet',
            '/check-student-id-card',
            '/exam-guidelines',
            '/exam-schedule',
            '/downloads',
            '/help-centre',
            '/contact-us',
            '/faqs',
            '/news-announcements',
            '/privacy-policy',
            '/terms-conditions',
            '/refund-policy',
            '/cookie-policy',
            '/data-protection-policy',
            '/disclaimer',
            '/grievance-redressal',
            '/data-deletion-request',
            '/mock-tests',
        ];

        foreach ($routes as $url) {
            $this->get($url)->assertStatus(200);
        }
    }

    public function test_dpdp_grievance_and_data_deletion_forms_persist(): void
    {
        $this->post('/grievance-redressal', [
            'name'    => 'Ritu Sharma',
            'mobile'  => '9876543210',
            'email'   => 'ritu@example.com',
            'subject' => 'Certificate Name Correction',
            'message' => 'Please update spelling of father name.',
            'type'    => 'grievance',
        ])->assertRedirect();

        $this->post('/data-deletion-request', [
            'name'    => 'Amit Kumar',
            'mobile'  => '9876543211',
            'subject' => 'Erase Old Enquiry',
            'message' => 'Please delete my old enquiry data under DPDP Act 2023.',
            'type'    => 'data_deletion',
        ])->assertRedirect();

        $this->assertDatabaseHas('enquiries', ['type' => 'grievance', 'name' => 'Ritu Sharma']);
        $this->assertDatabaseHas('enquiries', ['type' => 'data_deletion', 'name' => 'Amit Kumar']);
    }

    public function test_notification_queue_job_runs_on_test_transports(): void
    {
        Mail::fake();

        (new DispatchChannelNotificationJob('email', 'student@example.com', 'Test Alert', 'Hello from Bharat SkillNova'))->handle();
        (new DispatchChannelNotificationJob('sms', '9876543210', 'SMS Alert', 'Test SMS'))->handle();
        (new DispatchChannelNotificationJob('whatsapp', '9876543210', 'WA Alert', 'Test WhatsApp'))->handle();

        $this->assertTrue(true);
    }

    public function test_courses_category_and_search_filters_work_correctly(): void
    {
        $accCat = \App\Models\CourseCategory::create([
            'name' => 'Accounting & Finance Test',
            'slug' => 'accounting-finance-test',
            'status' => true,
        ]);
        $itCat = \App\Models\CourseCategory::create([
            'name' => 'Computer & IT Test',
            'slug' => 'computer-it-test',
            'status' => true,
        ]);

        \App\Models\Course::create([
            'category_id' => $accCat->id,
            'course_code' => 'TALLY-TST',
            'course_name' => 'Tally Prime Test Course',
            'slug' => 'tally-prime-test-course',
            'duration' => '3 Months',
            'eligibility' => '10th Pass',
            'status' => true,
        ]);
        \App\Models\Course::create([
            'category_id' => $itCat->id,
            'course_code' => 'BCC-TST',
            'course_name' => 'Basic Computer Test Course',
            'slug' => 'basic-computer-test-course',
            'duration' => '3 Months',
            'eligibility' => '8th Pass',
            'status' => true,
        ]);

        $this->get('/courses?search=&category=')
            ->assertStatus(200)
            ->assertDontSee('Clear Filters');

        $this->get('/courses?category=' . urlencode($accCat->slug))
            ->assertStatus(200)
            ->assertSee('Clear Filters')
            ->assertSee('selected', false)
            ->assertSee('Tally Prime Test Course')
            ->assertDontSee('Basic Computer Test Course');

        $this->get('/courses?category=Accounting')
            ->assertStatus(200)
            ->assertSee('Tally Prime Test Course')
            ->assertDontSee('Basic Computer Test Course');

        $this->get('/courses?search=Tally')
            ->assertStatus(200)
            ->assertSee('Tally Prime Test Course')
            ->assertDontSee('Basic Computer Test Course');
    }
}
