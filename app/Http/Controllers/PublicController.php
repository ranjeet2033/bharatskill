<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Course;
use App\Models\Enquiry;
use App\Models\Gallery;
use App\Models\MockTest;
use App\Models\Notice;
use App\Models\Setting;
use App\Models\State;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $featuredCourses = Course::where('status', true)->where('is_popular', true)->take(4)->get();
        if ($featuredCourses->count() < 4) {
            $featuredCourses = Course::where('status', true)->take(4)->get();
        }

        $allCourses = Course::where('status', true)->get();
        $states = State::where('status', true)->orderBy('name')->get();
        $galleries = Gallery::where('status', true)->orderBy('sort_order', 'asc')->latest('id')->take(12)->get();
        $notices = Notice::where('status', true)->latest()->take(5)->get();
        $banners = Banner::where('status', true)->orderBy('sort_order', 'asc')->latest('id')->get();

        $mockTests = MockTest::whereNull('parent_id')
            ->where('status', true)
            ->with(['course', 'chapters'])
            ->withCount(['questions', 'chapters'])
            ->latest('id')
            ->take(6)
            ->get();

        $stats = [
            'franchises' => \App\Models\Centre::where('status', 'active')->count(),
            'states' => \App\Models\Centre::where('status', 'active')->distinct('state_id')->count('state_id'),
            'students' => \App\Models\Student::count(),
            'courses' => Course::where('status', true)->count(),
            'mock_tests' => MockTest::whereNull('parent_id')->where('status', true)->count(),
        ];

        return view('pages.home', compact('featuredCourses', 'allCourses', 'states', 'galleries', 'notices', 'stats', 'banners', 'mockTests'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function company()
    {
        return view('pages.company');
    }

    public function chairman()
    {
        return view('pages.chairman');
    }

    public function mission()
    {
        return view('pages.mission');
    }

    public function members()
    {
        return view('pages.members');
    }

    public function facilities()
    {
        return view('pages.facilities');
    }

    public function gallery()
    {
        $categories = Gallery::where('status', true)->pluck('category')->unique();
        $items = Gallery::where('status', true)->orderBy('sort_order')->get();
        return view('pages.gallery', compact('categories', 'items'));
    }

    public function contact()
    {
        $states = State::where('status', true)->orderBy('name')->get();
        return view('pages.contact', compact('states'));
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'mobile' => 'required|string|max:20',
            'email' => 'nullable|email|max:191',
            'subject' => 'required|string|max:191',
            'message' => 'required|string',
            'state_id' => 'nullable|exists:states,id',
            'district_id' => 'nullable|exists:districts,id',
        ]);

        $validated['type'] = 'general_contact';
        $validated['status'] = 'new';

        Enquiry::create($validated);

        return back()->with('success', 'Thank you! Your message has been received. Our helpdesk team will contact you shortly.');
    }

    public function privacy()
    {
        return view('pages.privacy-policy');
    }

    public function terms()
    {
        return view('pages.terms-conditions');
    }

    public function refund()
    {
        return view('pages.refund-policy');
    }

    public function cookiePolicy()
    {
        return view('pages.dpdp-policy', [
            'policyTitle' => 'Cookie Policy',
            'policySubtitle' => 'How Bharat SkillNova uses essential and analytics cookies under DPDP Act 2023.',
            'policyBody' => [
                ['Essential Session Cookies', 'Used strictly for secure login sessions, CSRF protection, and role-based portal access across bharatskillnova.com, portal.bharatskillnova.com, and learn.bharatskillnova.com.'],
                ['Preference Cookies', 'Stores your selected theme mode (Light/Dark) and sidebar layout preferences locally in your browser.'],
                ['No Third-Party Ad Tracking', 'We do not sell personal browsing data to third-party ad networks. Guest mock test sessions use temporary local state only.'],
            ],
        ]);
    }

    public function dataProtection()
    {
        return view('pages.dpdp-policy', [
            'policyTitle' => 'Data Protection & DPDP Act Compliance (May 2027 Roadmap)',
            'policySubtitle' => 'Our phased compliance commitment under the Digital Personal Data Protection (DPDP) Act, 2023 — target full enforcement milestone: May 2027.',
            'isDpdpRoadmap' => true,
            'policyBody' => [
                ['1. Privacy Notice & Purpose Limitation', 'We collect student, faculty, and academy identification, academic records, fee receipts, and examination data solely for education delivery, ERP management, and QR-verified certification. Personal contact details of centres are masked on public directory pages.'],
                ['2. Explicit Consent & Withdrawal', 'Personal data is processed on the basis of clear, affirmative consent recorded with a timestamp. Users can request withdrawal of optional communications or exercise data rights at any time via our Grievance & Data Rights portal.'],
                ['3. Data Collection & Minimization', 'Only essential academic and administrative fields are collected. Guest mock test users on mocktest.bharatskillnova.com can attempt free tests without mandatory registration or permanent personal data storage.'],
                ['4. Storage, Academy Isolation & Retention', 'All passwords are cryptographically hashed, private documents are served through role-authorized routes, and every academy sees only its own records. Unconverted enquiries are scheduled for periodic purge, financial records are retained per statutory law, and issued certificate verification records remain intact for credential authenticity.'],
                ['5. Data Principal (User) Rights', 'Under the DPDP Act, users have the right to access a summary of their personal data, request correction of inaccurate records, request erasure where no statutory/certificate hold applies, nominate a representative, and seek grievance redressal.'],
                ['6. Children’s & Minor Learner Safeguards', 'For learners under 18 years of age, verifiable guardian or academy-attested consent is required during admission. No behavioural profiling or targeted advertising is performed on minor accounts.'],
                ['7. May 2027 Compliance Timeline & Breach Response', 'Bharat SkillNova is executing a phased compliance roadmap leading to May 2027—covering consent ledger upgrades, automated retention schedules, self-service data exports, and 72-hour statutory breach notification readiness.'],
            ],
        ]);
    }

    public function disclaimer()
    {
        return view('pages.dpdp-policy', [
            'policyTitle' => 'Disclaimer',
            'policySubtitle' => 'Course, examination, and certificate issuance limitations.',
            'policyBody' => [
                ['Certificate Scope & Issuer Clarity', 'Bharat SkillNova Development Mission clearly separates its own institutional certificates from external awarding body certificates. External logos are used only with written authorization.'],
                ['Public Verification', 'All official certificates and marksheets can be verified in real time via unique ID or QR scan at verify.bharatskillnova.com.'],
                ['Informational Accuracy', 'Course syllabi, schedules, and mock test patterns are updated periodically to align with current industry and exam standards.'],
            ],
        ]);
    }

    public function grievance()
    {
        return view('pages.dpdp-form', [
            'formTitle' => 'Grievance Redressal Policy & Form',
            'formSubtitle' => 'Submit data privacy, academic, or franchise grievances under DPDP Act 2023.',
            'enquiryType' => 'grievance',
            'submitRoute' => route('policy.grievance.submit'),
            'details' => [
                'Grievance Officer: Data Protection & Compliance Desk, Bharat SkillNova Development Mission',
                'Email: support@bharatskillnova.com | Helpline: +91 98765 43210',
                'Resolution SLA: Acknowledgement within 48 hours and resolution within 15 working days.',
            ],
        ]);
    }

    public function dataDeletion()
    {
        return view('pages.dpdp-form', [
            'formTitle' => 'Data Correction & Deletion Request',
            'formSubtitle' => 'Exercise your DPDP Act 2023 right to correct or erase personal data.',
            'enquiryType' => 'data_deletion',
            'submitRoute' => route('policy.data-deletion.submit'),
            'details' => [
                'Registered students and academy owners may request correction or erasure of personal data where no longer required for statutory/certificate verification records.',
                'Identity verification will be performed before processing any erasure request.',
            ],
        ]);
    }

    public function submitDpdpRequest(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'mobile' => 'required|string|max:20',
            'email' => 'nullable|email|max:191',
            'subject' => 'required|string|max:191',
            'message' => 'required|string',
            'type' => 'required|in:grievance,data_deletion',
            'dpdp_consent' => 'accepted',
        ], [
            'dpdp_consent.accepted' => 'Please confirm your DPDP Act consent before submitting your request.',
        ]);

        unset($validated['dpdp_consent']);
        $validated['message'] = trim($validated['message']) . "\n\n[DPDP Consent Accepted: " . now()->toDateTimeString() . "]";
        $validated['status'] = 'new';
        Enquiry::create($validated);

        return back()->with('success', 'Your DPDP Act request and consent record have been logged with our Grievance Officer. We will respond shortly.');
    }

    public function faqs()
    {
        return view('pages.faqs');
    }

    public function news()
    {
        $notices = Notice::where('status', true)->latest()->paginate(12);
        return view('pages.news', compact('notices'));
    }

    public function franchiseOverview()
    {
        return view('pages.bsn-info', [
            'pageTitle'    => 'Franchise Overview & Benefits',
            'pageSubtitle' => 'Partner with Bharat SkillNova Development Mission to launch or digitize your skill academy.',
            'badge'        => 'Franchise Program',
            'sections'     => [
                ['Why Partner with Bharat SkillNova?', 'Get a unified Academy ERP, Student Portal, Study & Mock Test Portal, and QR-verified certificates under one trusted national brand.'],
                ['Complete Digital Support', 'Manage admissions, fees, batches, attendance, exams, marksheets, and academy-isolated study material from day one.'],
                ['Low Setup Overhead & High Trust', 'Transparent affiliation process with unique Centre Code allocation, marketing kits, and dedicated onboarding training.'],
            ],
            'ctaLabel' => 'Apply for Franchise →',
            'ctaUrl'   => route('franchise.apply'),
        ]);
    }

    public function franchiseModels()
    {
        return view('pages.bsn-info', [
            'pageTitle'    => 'Franchise Models, Fees & Charges',
            'pageSubtitle' => 'Flexible affiliation models tailored for District Centres, Block Academies, and Skill Labs.',
            'badge'        => 'Models & Fees',
            'sections'     => [
                ['1. Authorised Skill Academy (Standard)', 'Ideal for computer & vocational training centres (minimum 3–5 systems, 300+ sq. ft.). Includes full Academy ERP, Student Portal, and Certificate issuance.'],
                ['2. District / Nodal Hub Model', 'Designed for multi-batch institutions offering IT, Accounting/GST, Digital Skills, and Vocational programs with dedicated faculty & exam support.'],
                ['Transparent Fee & Wallet Structure', 'One-time affiliation/onboarding fee with prepaid centre wallet ledger for student registrations and certificate processing. Contact Head Office for current fee schedule.'],
            ],
            'ctaLabel' => 'Apply Now →',
            'ctaUrl'   => route('franchise.apply'),
        ]);
    }

    public function franchiseEligibility()
    {
        return view('pages.bsn-info', [
            'pageTitle'    => 'Eligibility & Infrastructure Requirements',
            'pageSubtitle' => 'Minimum academic, space, and lab infrastructure required for Bharat SkillNova affiliation.',
            'badge'        => 'Eligibility & Infra',
            'sections'     => [
                ['Applicant Eligibility', 'Educational trust, society, company, or individual proprietor with relevant academic/management background and valid KYC documents.'],
                ['Space & Classroom', 'Minimum 300 sq. ft. clean, well-ventilated premises with dedicated reception/counselling area and theory/practical space.'],
                ['Computer Lab & Internet', 'Minimum 3–5 functional computer systems, broadband internet connection, power backup, and projector/display for digital classes.'],
            ],
            'ctaLabel' => 'Submit Application →',
            'ctaUrl'   => route('franchise.apply'),
        ]);
    }

    public function franchiseOnboarding()
    {
        return view('pages.bsn-info', [
            'pageTitle'    => 'Onboarding, Training, Renewal & Compliance',
            'pageSubtitle' => '9-step franchise onboarding journey and annual renewal compliance.',
            'badge'        => 'Onboarding & Renewal',
            'sections'     => [
                ['9-Step Onboarding Workflow', 'Apply → Document Verification → Approval → Agreement → Fee Recording → Centre Code Generation → Account Creation → Training → Centre Activation.'],
                ['Faculty & Admin Training', 'Live onboarding walkthrough covering admissions, fee receipts, attendance, marks entry, and academy-isolated LMS uploads.'],
                ['Annual Renewal & Compliance', 'Centres receive automated renewal alerts 30 days prior to affiliation expiry (`valid_upto`) to keep portal access active without interruption.'],
            ],
            'ctaLabel' => 'Track Application Status →',
            'ctaUrl'   => route('franchise.status'),
        ]);
    }

    public function franchiseFaqs()
    {
        return view('pages.bsn-info', [
            'pageTitle'    => 'Franchise Frequently Asked Questions',
            'pageSubtitle' => 'Common questions from prospective academy partners.',
            'badge'        => 'Franchise FAQs',
            'sections'     => [
                ['How long does franchise approval take?', 'Once all required documents are uploaded, verification and approval typically complete within 24–48 business hours.'],
                ['Is our academy study material private?', 'Yes. Study material is strictly isolated academy-wise and course-wise. Another academy’s students can never access your uploaded content.'],
                ['What if a document is missing?', 'Our verification team raises a Missing-Document Request visible on Application Status, where you can directly upload the requested files.'],
            ],
            'ctaLabel' => 'Find Authorised Centre →',
            'ctaUrl'   => route('franchise.search'),
        ]);
    }

    public function examGuidelines()
    {
        return view('pages.exam-guidelines');
    }

    public function examSchedule()
    {
        $exams = \App\Models\Exam::with('course')
            ->where('status', '!=', 'cancelled')
            ->latest('exam_date')
            ->take(12)
            ->get();

        return view('pages.exam-schedule', compact('exams'));
    }

    public function downloads()
    {
        $downloads = \App\Models\Download::where('status', true)->latest()->take(20)->get();
        return view('pages.downloads-public', compact('downloads'));
    }

    public function helpCentre()
    {
        return view('pages.bsn-info', [
            'pageTitle'    => 'Student, Academy & Faculty Help Centre',
            'pageSubtitle' => 'Dedicated support channels for all Bharat SkillNova users.',
            'badge'        => 'Help Centre',
            'sections'     => [
                ['Student Help Centre', 'Forgot your Academy ID or password, need help with admit cards, fee receipts, or mock tests? Log in to raise a Support Ticket or contact your academy.'],
                ['Academy & Franchise Help Centre', 'Need assistance with centre onboarding, wallet top-ups, student admissions, or certificate requests? Use the Academy Support Desk.'],
                ['Faculty Help Centre', 'Support for batch attendance, uploading academy-isolated PDFs/videos/assignments, and entering marks.'],
            ],
            'ctaLabel' => 'Contact Support →',
            'ctaUrl'   => route('contact'),
        ]);
    }
}
