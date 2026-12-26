<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Setting;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AdminAuthorityController extends Controller
{
    /**
     * Display the Super Admin Authority & Staff Management hub.
     */
    public function index()
    {
        $saved = Setting::getAllKeyValues();

        $defaults = [
            // Staff Signature & Position
            'staff_signatory_name'        => 'Academic Staff',
            'staff_position'              => 'Academic Coordinator',
            'staff_signature'             => null,

            // Upper Admin Signature & Position
            'upper_admin_name'            => 'Exam Controller',
            'upper_admin_position'        => 'Controller of Examinations',
            'upper_admin_signature'       => $saved['exam_controller_signature'] ?? null,

            // Head Office Signature & Position
            'head_office_signatory_name'  => $saved['authorized_signatory_name'] ?? 'Authorised Signatory',
            'head_office_position'        => 'Director / Head Office',
            'head_office_signature'       => $saved['authorized_signature'] ?? null,

            // Head Office Staff Logo & Signature
            'head_office_staff_name'      => 'Head Office Staff',
            'head_office_staff_position'  => 'Head Office Executive',
            'head_office_staff_logo'      => null,
            'head_office_staff_signature' => null,
        ];

        $authority = array_merge($defaults, $saved);

        return view('admin.authority.index', compact('authority'));
    }

    /**
     * Update Staff, Upper Admin, Head Office signatures/positions and Head Office Staff Logo & Signature.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'staff_signatory_name'        => ['required', 'string', 'max:120'],
            'staff_position'              => ['required', 'string', 'max:150'],
            'staff_signature'             => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:2048'],

            'upper_admin_name'            => ['required', 'string', 'max:120'],
            'upper_admin_position'        => ['required', 'string', 'max:150'],
            'upper_admin_signature'       => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:2048'],

            'head_office_signatory_name'  => ['required', 'string', 'max:120'],
            'head_office_position'        => ['required', 'string', 'max:150'],
            'head_office_signature'       => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:2048'],

            'head_office_staff_name'      => ['nullable', 'string', 'max:120'],
            'head_office_staff_position'  => ['nullable', 'string', 'max:150'],
            'head_office_staff_logo'      => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:2048'],
            'head_office_staff_signature' => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:2048'],
        ]);

        return DB::transaction(function () use ($request, $validated) {
            // 1. Staff Signature & Position
            Setting::set('staff_signatory_name', trim($validated['staff_signatory_name']), 'authority');
            Setting::set('staff_position', trim($validated['staff_position']), 'authority');

            if ($request->boolean('remove_staff_signature')) {
                Setting::set('staff_signature', '', 'authority');
            } elseif ($request->hasFile('staff_signature')) {
                $path = FileUploadService::uploadImage($request->file('staff_signature'), 'uploads/settings');
                Setting::set('staff_signature', $path, 'authority');
            }

            // 2. Upper Admin Signature & Position (synced with exam_controller_signature)
            Setting::set('upper_admin_name', trim($validated['upper_admin_name']), 'authority');
            Setting::set('upper_admin_position', trim($validated['upper_admin_position']), 'authority');

            if ($request->boolean('remove_upper_admin_signature')) {
                Setting::set('upper_admin_signature', '', 'authority');
                Setting::set('exam_controller_signature', '', 'branding');
            } elseif ($request->hasFile('upper_admin_signature')) {
                $path = FileUploadService::uploadImage($request->file('upper_admin_signature'), 'uploads/settings');
                Setting::set('upper_admin_signature', $path, 'authority');
                Setting::set('exam_controller_signature', $path, 'branding');
            }

            // 3. Head Office Signature & Position (synced with authorized_signature / authorized_signatory_name)
            Setting::set('head_office_signatory_name', trim($validated['head_office_signatory_name']), 'authority');
            Setting::set('head_office_position', trim($validated['head_office_position']), 'authority');
            Setting::set('authorized_signatory_name', trim($validated['head_office_signatory_name']), 'branding');

            if ($request->boolean('remove_head_office_signature')) {
                Setting::set('head_office_signature', '', 'authority');
                Setting::set('authorized_signature', '', 'branding');
            } elseif ($request->hasFile('head_office_signature')) {
                $path = FileUploadService::uploadImage($request->file('head_office_signature'), 'uploads/settings');
                Setting::set('head_office_signature', $path, 'authority');
                Setting::set('authorized_signature', $path, 'branding');
            }

            // 4. Head Office Staff Logo & Signature
            Setting::set('head_office_staff_name', trim($validated['head_office_staff_name'] ?? 'Head Office Staff'), 'authority');
            Setting::set('head_office_staff_position', trim($validated['head_office_staff_position'] ?? 'Head Office Executive'), 'authority');

            if ($request->boolean('remove_head_office_staff_logo')) {
                Setting::set('head_office_staff_logo', '', 'authority');
            } elseif ($request->hasFile('head_office_staff_logo')) {
                $path = FileUploadService::uploadImage($request->file('head_office_staff_logo'), 'uploads/settings');
                Setting::set('head_office_staff_logo', $path, 'authority');
            }

            if ($request->boolean('remove_head_office_staff_signature')) {
                Setting::set('head_office_staff_signature', '', 'authority');
            } elseif ($request->hasFile('head_office_staff_signature')) {
                $path = FileUploadService::uploadImage($request->file('head_office_staff_signature'), 'uploads/settings');
                Setting::set('head_office_staff_signature', $path, 'authority');
            }

            AuditLog::record('authority_staff_updated', null, null, [
                'updated_by' => auth()->id(),
                'ip'         => $request->ip(),
            ]);

            Cache::forget('bsn_institute_settings');

            return redirect()->route('admin.authority.index')
                ->with('success', 'Authority & Staff signatures, positions, and Head Office Staff logo updated successfully. Changes are live across all certificates, documents, and portals.');
        });
    }
}
