<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Centre;
use App\Models\Setting;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminIdCardDesignController extends Controller
{
    public static function presets(): array
    {
        return [
            'tricolour_skillnova' => [
                'label'        => 'Bharat SkillNova Tricolour (Recommended)',
                'primary'      => '#0B3D91',
                'accent'       => '#FF8A00',
                'secondary'    => '#0F9D58',
                'layout'       => 'modern_tricolour',
                'header_label' => 'Authorized by: BHARAT SKILLNOVA',
            ],
            'royal_navy_gold' => [
                'label'        => 'Royal Navy & Gold Executive',
                'primary'      => '#0F2447',
                'accent'       => '#D97706',
                'secondary'    => '#1E40AF',
                'layout'       => 'corporate_badge',
                'header_label' => 'Authorized by: BHARAT SKILLNOVA',
            ],
            'emerald_modern' => [
                'label'        => 'Emerald Skill Green',
                'primary'      => '#064E3B',
                'accent'       => '#0F9D58',
                'secondary'    => '#10B981',
                'layout'       => 'modern_tricolour',
                'header_label' => 'Authorized by: BHARAT SKILLNOVA',
            ],
            'classic_olive' => [
                'label'        => 'Classic Navy & Olive (Legacy)',
                'primary'      => '#0d2238',
                'accent'       => '#8f9f1b',
                'secondary'    => '#0d2238',
                'layout'       => 'classic_wedge',
                'header_label' => 'Authorized by: BHARAT SKILLNOVA',
            ],
        ];
    }

    public static function getDesignConfig(string $mode = 'published'): array
    {
        $prefix = $mode === 'draft' ? 'id_card_draft_' : 'id_card_published_';

        $defaultPrimary   = $mode === 'draft' ? '#0B3D91' : '#0d2238';
        $defaultAccent    = $mode === 'draft' ? '#FF8A00' : '#8f9f1b';
        $defaultSecondary = $mode === 'draft' ? '#0F9D58' : '#0d2238';
        $defaultLayout    = $mode === 'draft' ? 'modern_tricolour' : 'classic_wedge';
        $defaultTheme     = $mode === 'draft' ? 'tricolour_skillnova' : 'classic_olive';

        return [
            'theme'        => Setting::get($prefix . 'theme', $defaultTheme),
            'primary'      => Setting::get($prefix . 'primary', $defaultPrimary),
            'accent'       => Setting::get($prefix . 'accent', $defaultAccent),
            'secondary'    => Setting::get($prefix . 'secondary', $defaultSecondary),
            'layout'       => Setting::get($prefix . 'layout', $defaultLayout),
            'header_label' => Setting::get($prefix . 'header_label', 'Authorized by: ' . Setting::get('institute_name', 'BHARAT SKILLNOVA')),
        ];
    }

    public function index()
    {
        $presets = self::presets();
        $publishedConfig = self::getDesignConfig('published');
        $draftConfig = self::getDesignConfig('draft');

        $approvalStatus = Setting::get('id_card_approval_status', 'approved');
        $approvedBy = Setting::get('id_card_published_approved_by', 'System Default');
        $approvedAt = Setting::get('id_card_published_approved_at');
        $draftUpdatedBy = Setting::get('id_card_draft_updated_by');
        $draftUpdatedAt = Setting::get('id_card_draft_updated_at');

        $student = Student::withoutGlobalScope('centre_isolation')
            ->with(['centre.state', 'centre.district', 'admissions.course', 'admissions.batch', 'state', 'district'])
            ->latest('id')
            ->first();

        if (!$student) {
            $centre = Centre::with(['state', 'district'])->first() ?? new Centre([
                'centre_name' => 'Bharat SkillNova Sample Academy',
                'centre_code' => 'BSN-1001',
                'address'     => 'Connaught Place, New Delhi',
            ]);
            $student = new Student([
                'full_name'       => 'Aarav Kumar',
                'roll_no'         => 'BSN2601001',
                'registration_no' => 'BSN/2026/1001',
                'father_name'     => 'Rajesh Kumar',
                'mother_name'     => 'Sunita Devi',
                'mobile'          => '9876543210',
                'email'           => 'aarav@example.com',
                'dob'             => '2004-05-14',
            ]);
            $student->setRelation('centre', $centre);
            $admission = null;
        } else {
            $centre = $student->centre ?? Centre::with(['state', 'district'])->first();
            $admission = $student->admissions->first();
        }

        return view('admin.id_card_design.index', compact(
            'presets',
            'publishedConfig',
            'draftConfig',
            'approvalStatus',
            'approvedBy',
            'approvedAt',
            'draftUpdatedBy',
            'draftUpdatedAt',
            'student',
            'centre',
            'admission'
        ));
    }

    /**
     * Save ID Card colour & layout changes as a DRAFT only.
     * Never goes live until Management approves.
     */
    public function saveDraft(Request $request)
    {
        $validated = $request->validate([
            'theme'        => ['required', 'string', 'max:50'],
            'primary'      => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent'       => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'secondary'    => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'layout'       => ['required', 'in:modern_tricolour,corporate_badge,classic_wedge'],
            'header_label' => ['required', 'string', 'max:80'],
        ]);

        Setting::set('id_card_draft_theme', $validated['theme'], 'id_card');
        Setting::set('id_card_draft_primary', $validated['primary'], 'id_card');
        Setting::set('id_card_draft_accent', $validated['accent'], 'id_card');
        Setting::set('id_card_draft_secondary', $validated['secondary'], 'id_card');
        Setting::set('id_card_draft_layout', $validated['layout'], 'id_card');
        Setting::set('id_card_draft_header_label', trim($validated['header_label']), 'id_card');
        Setting::set('id_card_approval_status', 'pending_approval', 'id_card');
        Setting::set('id_card_draft_updated_by', Auth::user()?->name ?? 'Admin', 'id_card');
        Setting::set('id_card_draft_updated_at', now()->format('d M Y, h:i A'), 'id_card');

        AuditLog::record('id_card_design_draft_saved', null, null, [
            'updated_by' => Auth::id(),
            'theme'      => $validated['theme'],
            'layout'     => $validated['layout'],
        ]);

        return redirect()->route('admin.id-card-design.index')
            ->with('success', 'Draft ID Card design saved for Management review. Live Student ID Cards have NOT been changed yet.');
    }

    /**
     * Management Approval Gate: publishes the approved draft to live Student ID Cards.
     */
    public function approve(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->isSuperAdmin()) {
            abort(403, 'Only Management (Super Admin) can approve and publish the final Student ID Card design.');
        }

        $draft = self::getDesignConfig('draft');

        Setting::set('id_card_published_theme', $draft['theme'], 'id_card');
        Setting::set('id_card_published_primary', $draft['primary'], 'id_card');
        Setting::set('id_card_published_accent', $draft['accent'], 'id_card');
        Setting::set('id_card_published_secondary', $draft['secondary'], 'id_card');
        Setting::set('id_card_published_layout', $draft['layout'], 'id_card');
        Setting::set('id_card_published_header_label', $draft['header_label'], 'id_card');
        Setting::set('id_card_approval_status', 'approved', 'id_card');
        Setting::set('id_card_published_approved_by', $user->name, 'id_card');
        Setting::set('id_card_published_approved_at', now()->format('d M Y, h:i A'), 'id_card');

        AuditLog::record('id_card_design_approved', null, null, [
            'approved_by' => $user->id,
            'theme'       => $draft['theme'],
            'layout'      => $draft['layout'],
        ]);

        return redirect()->route('admin.id-card-design.index')
            ->with('success', 'Management Approval recorded! The new Student ID Card colour & design is now published live.');
    }

    /**
     * Discard unapproved draft and revert draft values back to the live published design.
     */
    public function revert()
    {
        $published = self::getDesignConfig('published');

        Setting::set('id_card_draft_theme', $published['theme'], 'id_card');
        Setting::set('id_card_draft_primary', $published['primary'], 'id_card');
        Setting::set('id_card_draft_accent', $published['accent'], 'id_card');
        Setting::set('id_card_draft_secondary', $published['secondary'], 'id_card');
        Setting::set('id_card_draft_layout', $published['layout'], 'id_card');
        Setting::set('id_card_draft_header_label', $published['header_label'], 'id_card');
        Setting::set('id_card_approval_status', 'approved', 'id_card');

        AuditLog::record('id_card_design_draft_reverted', null, null, [
            'reverted_by' => Auth::id(),
        ]);

        return redirect()->route('admin.id-card-design.index')
            ->with('info', 'Draft reverted to the currently published live ID Card design.');
    }
}
