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
        $this->get('/data-protection-policy')
            ->assertStatus(200)
            ->assertSee('May 2027');

        $this->post('/grievance-redressal', [
            'name'         => 'Ritu Sharma',
            'mobile'       => '9876543210',
            'email'        => 'ritu@example.com',
            'subject'      => 'Certificate Name Correction',
            'message'      => 'Please update spelling of father name.',
            'type'         => 'grievance',
            'dpdp_consent' => '1',
        ])->assertRedirect();

        $this->post('/data-deletion-request', [
            'name'         => 'Amit Kumar',
            'mobile'       => '9876543211',
            'subject'      => 'Erase Old Enquiry',
            'message'      => 'Please delete my old enquiry data under DPDP Act 2023.',
            'type'         => 'data_deletion',
            'dpdp_consent' => '1',
        ])->assertRedirect();

        $this->post('/data-deletion-request', [
            'name'    => 'No Consent User',
            'mobile'  => '9876543212',
            'subject' => 'Missing Consent',
            'message' => 'Should fail without consent.',
            'type'    => 'data_deletion',
        ])->assertSessionHasErrors('dpdp_consent');

        $this->assertDatabaseHas('enquiries', ['type' => 'grievance', 'name' => 'Ritu Sharma']);
        $this->assertDatabaseHas('enquiries', ['type' => 'data_deletion', 'name' => 'Amit Kumar']);
        $this->assertDatabaseMissing('enquiries', ['name' => 'No Consent User']);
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

    public function test_public_centre_details_and_locator_show_only_short_info_without_mobile_or_email(): void
    {
        $state = \App\Models\State::first() ?? \App\Models\State::create(['name' => 'Bihar', 'code' => 'BR', 'status' => true]);
        $district = \App\Models\District::where('state_id', $state->id)->first()
            ?? \App\Models\District::create(['state_id' => $state->id, 'name' => 'Patna', 'status' => true]);

        $centre = \App\Models\Centre::create([
            'centre_code'   => 'BSN-PRIV-01',
            'centre_name'   => 'Privacy Checked Academy',
            'director_name' => 'Hidden Director Name',
            'email'         => 'secret.centre.email@example.com',
            'mobile'        => '9999888877',
            'address'       => 'Hidden Secret Street 99',
            'state_id'      => $state->id,
            'district_id'   => $district->id,
            'city'          => 'Patna',
            'pincode'          => '800001',
            'affiliation_date' => now()->toDateString(),
            'status'           => 'active',
        ]);

        // 1. Centre Locator (/search_centre) shows only Reg No, Centre Name, Short Location, Last Updated
        $locatorResp = $this->get('/search_centre?keyword=BSN-PRIV-01');
        $locatorResp->assertOk()
            ->assertSee('BSN-PRIV-01')
            ->assertSee('Privacy Checked Academy')
            ->assertSee('Patna')
            ->assertSee('Last Updated:')
            ->assertDontSee('9999888877')
            ->assertDontSee('secret.centre.email@example.com')
            ->assertDontSee('Hidden Director Name')
            ->assertDontSee('Hidden Secret Street 99');

        // 2. Public Centre Details Page (/c/{code}) shows only short details, NO mobile/email/personal contact
        $detailsResp = $this->get(route('franchise.landing.code', $centre->centre_code));
        $detailsResp->assertOk()
            ->assertSee('BSN-PRIV-01')
            ->assertSee('Privacy Checked Academy')
            ->assertSee('Last Updated')
            ->assertDontSee('9999888877')
            ->assertDontSee('secret.centre.email@example.com')
            ->assertDontSee('Hidden Secret Street 99');
    }

    public function test_proposed_nine_item_menu_structure_renders_in_header(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $expectedOldMenu = [
            'Home',
            'About Us',
            'Courses',
            'Students',
            'Study',
            'Franchise',
            'Certificate Verification',
            'Fees',
            'Contact Us',
        ];

        $response->assertSeeInOrder($expectedOldMenu, false);
        $response->assertDontSee('New Student Registration');
        $response->assertSee('target="_blank"', false);

        // Unified Study route (/study) and direct student form URL (/admission-apply) both work
        $this->get(route('study.index'))->assertStatus(200);
        $this->get(route('admission.apply'))->assertStatus(200);
    }

    public function test_centre_branding_student_login_button_and_banner_sync(): void
    {
        // 1. Dynamic main website banner appears when active
        $banner = \App\Models\Banner::create([
            'title'      => 'Live Skill Mission Banner',
            'subtitle'   => 'Admissions Open 2026',
            'image_path' => 'images/bsn/hero-home.webp',
            'sort_order' => 1,
            'status'     => true,
        ]);

        $this->get('/')->assertOk()->assertSee('Live Skill Mission Banner');

        $banner->update(['status' => false]);
        $this->get('/')->assertOk()->assertDontSee('Live Skill Mission Banner');

        // 2. Affiliate centre landing page has Student Login button, custom colors, & custom favicon
        $state = \App\Models\State::first() ?? \App\Models\State::create(['name' => 'Delhi', 'code' => 'DL']);
        $district = \App\Models\District::first() ?? \App\Models\District::create(['state_id' => $state->id, 'name' => 'New Delhi']);

        $centre = \App\Models\Centre::create([
            'centre_code'      => 'BSN-BR-01',
            'centre_name'      => 'Branded Affiliate Academy',
            'director_name'    => 'Suresh Verma',
            'mobile'           => '9876501122',
            'email'            => 'branded@example.com',
            'address'          => '101 Main Road',
            'city'             => 'Delhi',
            'state_id'         => $state->id,
            'district_id'      => $district->id,
            'pincode'          => '110001',
            'affiliation_date' => now()->toDateString(),
            'status'           => 'active',
        ]);

        \App\Models\CentreLandingPage::create([
            'centre_id'      => $centre->id,
            'slug'           => 'branded-affiliate-academy',
            'theme_color'    => '#123456',
            'accent_color'   => '#abcdef',
            'custom_favicon' => 'centres/landing/favicons/test.png',
            'is_published'   => true,
        ]);

        $this->get(route('franchise.landing.code', $centre->centre_code))
            ->assertOk()
            ->assertSee('Student Login')
            ->assertSee('#123456')
            ->assertSee('#abcdef')
            ->assertSee('centres/landing/favicons/test.png')
            ->assertSee('Unified Study Portal (All Students)', false);
    }

    public function test_homepage_study_portal_banner_and_guest_portal_flow(): void
    {
        $home = $this->get('/');
        $home->assertOk()
            ->assertSee('Study &amp; Mock Test Portal', false)
            ->assertSee('For All Students')
            ->assertSee('Mock Tests')
            ->assertSee('Free Notes')
            ->assertSee('Govt. Exams')
            ->assertSee('Free Guest Access')
            ->assertSee('Click Now')
            ->assertSee('No Login Needed');

        $this->post('/study/guest-enter', [
            'guest_name'   => 'Rahul Guest',
            'guest_mobile' => '9876500001',
        ])->assertRedirect(route('mock-tests.index'));

        $this->get('/mock-tests')
            ->assertOk()
            ->assertSee('Please Register / Login to Access This Content');
    }

    public function test_hostinger_subdomain_setup_command_links_without_duplicating_code(): void
    {
        $tempBase = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'bsn_sub_test_' . uniqid();
        mkdir($tempBase . DIRECTORY_SEPARATOR . 'public', 0777, true);
        mkdir($tempBase . DIRECTORY_SEPARATOR . 'student', 0777, true);
        mkdir($tempBase . DIRECTORY_SEPARATOR . 'study', 0777, true);

        try {
            $this->artisan('bsn:setup-subdomains', [
                '--base'       => $tempBase,
                '--subdomains' => 'student,study',
                '--bridge'     => true,
            ])->assertExitCode(0);

            $this->assertFileExists($tempBase . DIRECTORY_SEPARATOR . 'student' . DIRECTORY_SEPARATOR . 'index.php');
            $this->assertFileExists($tempBase . DIRECTORY_SEPARATOR . 'student' . DIRECTORY_SEPARATOR . '.htaccess');
            $this->assertFileExists($tempBase . DIRECTORY_SEPARATOR . 'study' . DIRECTORY_SEPARATOR . 'index.php');
            $this->assertFileExists($tempBase . DIRECTORY_SEPARATOR . 'study' . DIRECTORY_SEPARATOR . '.htaccess');
        } finally {
            \Illuminate\Support\Facades\File::deleteDirectory($tempBase);
        }
    }

    public function test_all_login_urls_and_subdomain_route_order(): void
    {
        $this->get('/student')->assertOk()->assertSee('studentLoginId');
        $this->get('/student/login')->assertOk()->assertSee('studentLoginId');
        $this->get('/study/login')->assertOk()->assertSee('Registered Student Mock Test Login');
        $this->get('/mocktest/login')->assertOk()->assertSee('Registered Student Mock Test Login');
        $this->get('/login')->assertOk();
        $this->get('/login?role=student')->assertRedirect(route('student.login'));

        // Logged-in student visiting Admin/Academy login (?role=super_admin) sees login form instead of redirecting to student dashboard
        $studentUser = \App\Models\User::where('role', 'student')->where('is_active', true)->first();
        if ($studentUser) {
            $this->actingAs($studentUser)->get('/login?role=super_admin')->assertOk();
            $this->actingAs($studentUser)->get('/login?role=academy')->assertOk();
        }
    }

    public function test_super_admin_can_toggle_student_self_registration_on_and_off(): void
    {
        $admin = \App\Models\User::where('role', 'super_admin')->first();
        $this->assertNotNull($admin);

        // Default OFF: hidden from public menu & /admission-apply closed
        $this->get('/')->assertOk()->assertDontSee('New Student Registration');
        $this->get(route('admission.apply'))
            ->assertOk()
            ->assertSee('Student Self-Registration Currently Closed');
        $this->post(route('admission.apply.submit'), ['applicant_name' => 'Fake Tester'])
            ->assertRedirect()
            ->assertSessionHas('error');

        // Turn ON: visible in public Students dropdown, Student Login, & /admission-apply open
        $this->actingAs($admin)
            ->post(route('admin.admissions.toggle-self-registration'))
            ->assertRedirect();

        $this->get('/')->assertOk()->assertSee('New Student Registration');
        $this->get(route('student.login'))->assertOk()->assertSee('New Student Registration');
        $this->get(route('admission.apply'))
            ->assertOk()
            ->assertDontSee('Student Self-Registration Currently Closed');

        // Turn back OFF
        $this->actingAs($admin)
            ->post(route('admin.admissions.toggle-self-registration'))
            ->assertRedirect();

        $this->get('/')->assertOk()->assertDontSee('New Student Registration');
    }

    public function test_student_subdomain_header_hides_admin_and_erp_logins(): void
    {
        config(['bharatskillnova.student_host' => 'student.bharatskillnova.com']);

        $this->get('http://student.bharatskillnova.com/student')
            ->assertOk()
            ->assertSee('Student Login')
            ->assertDontSee('Super Admin (Head Office)')
            ->assertDontSee('Academy Admin Login')
            ->assertDontSee('Exam Controller Login')
            ->assertDontSee('Apply for Franchise');
    }
}
