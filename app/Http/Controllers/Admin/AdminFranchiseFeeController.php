<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Centre;
use App\Models\Course;
use App\Models\FranchiseCourseFee;
use App\Models\Setting;
use Illuminate\Http\Request;

class AdminFranchiseFeeController extends Controller
{
    public function index()
    {
        $courses = Course::where('status', true)->orderBy('course_name')->get();
        $centres = Centre::where('status', 'active')->orderBy('centre_name')->get();
        $overrides = FranchiseCourseFee::with(['centre', 'course'])->latest()->get();
        $globalDefault = (float) Setting::get('franchise_admission_commission', 200.00);

        return view('admin.franchise_fees.index', compact('courses', 'centres', 'overrides', 'globalDefault'));
    }

    public function updateCourseFees(Request $request)
    {
        $validated = $request->validate([
            'course_fees'   => 'required|array',
            'course_fees.*' => 'nullable|numeric|min:0|max:100000',
        ]);

        foreach ($validated['course_fees'] as $courseId => $fee) {
            Course::where('id', (int) $courseId)->update([
                'franchise_registration_fee' => ($fee === null || $fee === '') ? null : (float) $fee,
            ]);
        }

        AuditLog::record('course_franchise_fees_updated', null, null, ['updated_by' => auth()->id()]);

        return back()->with('success', 'Course-wise default franchise wallet fees updated successfully.');
    }

    public function storeOverride(Request $request)
    {
        $validated = $request->validate([
            'centre_id'     => 'required|exists:centres,id',
            'course_id'     => 'required|exists:courses,id',
            'admission_fee' => 'required|numeric|min:0|max:100000',
        ]);

        $override = FranchiseCourseFee::updateOrCreate(
            [
                'centre_id' => $validated['centre_id'],
                'course_id' => $validated['course_id'],
            ],
            [
                'admission_fee' => (float) $validated['admission_fee'],
            ]
        );

        AuditLog::record('franchise_course_fee_override_saved', $override, null, $validated);

        return back()->with('success', 'Custom franchise + course admission fee saved successfully.');
    }

    public function destroyOverride(FranchiseCourseFee $franchiseCourseFee)
    {
        $old = $franchiseCourseFee->toArray();
        $franchiseCourseFee->delete();
        AuditLog::record('franchise_course_fee_override_deleted', null, $old, null);

        return back()->with('success', 'Custom override removed. Standard Course / Global default fee will now apply.');
    }
}
