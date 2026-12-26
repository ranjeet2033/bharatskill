<?php

namespace App\Services;

use App\Models\MockTest;
use App\Models\MockTestAttempt;
use App\Models\Student;

class StudentMockTestProgressService
{
    /**
     * Compute course-assigned mock test completion and score metrics for a student.
     */
    public static function getProgress(Student $student): array
    {
        $courseIds = $student->admissions()
            ->pluck('course_id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (empty($courseIds) && !empty($student->course_id)) {
            $courseIds = [(int) $student->course_id];
        }

        $playableTestIds = [];
        if (!empty($courseIds)) {
            $topTests = MockTest::whereNull('parent_id')
                ->where('status', true)
                ->whereIn('course_id', $courseIds)
                ->with(['chapters' => fn ($q) => $q->where('status', true)])
                ->get();

            foreach ($topTests as $test) {
                if ($test->chapters->isNotEmpty()) {
                    foreach ($test->chapters as $chapter) {
                        $playableTestIds[] = $chapter->id;
                    }
                } else {
                    $playableTestIds[] = $test->id;
                }
            }
            $playableTestIds = array_values(array_unique($playableTestIds));
        }

        $totalTests = count($playableTestIds);

        $courseAttempts = !empty($playableTestIds)
            ? MockTestAttempt::where('student_id', $student->id)
                ->whereIn('mock_test_id', $playableTestIds)
                ->whereNotNull('completed_at')
                ->with('mockTest')
                ->latest('completed_at')
                ->get()
            : collect();

        // Fallback to all student attempts if no course-linked tests exist yet
        $allAttempts = $courseAttempts->isNotEmpty()
            ? $courseAttempts
            : MockTestAttempt::where('student_id', $student->id)
                ->whereNotNull('completed_at')
                ->with('mockTest')
                ->latest('completed_at')
                ->get();

        $completedTestIds = $courseAttempts->pluck('mock_test_id')->unique()->values()->all();
        $completedTests = count($completedTestIds);
        $remainingTests = max(0, $totalTests - $completedTests);

        $completionPercentage = $totalTests > 0
            ? (int) min(100, round(($completedTests / $totalTests) * 100))
            : 0;
        $remainingPercentage = max(0, 100 - $completionPercentage);

        $mandatoryTarget = 90;
        $isMandatoryMet = $totalTests > 0 && $completionPercentage >= $mandatoryTarget;

        // Score metrics across best attempt per test
        $bestPerTest = $allAttempts->groupBy('mock_test_id')->map(fn ($group) => $group->max('percentage'));
        $averageScore = $bestPerTest->isNotEmpty() ? round((float) $bestPerTest->avg(), 1) : 0.0;
        $bestScore = $allAttempts->isNotEmpty() ? round((float) $allAttempts->max('percentage'), 1) : 0.0;
        $passedTests = $allAttempts->where('is_passed', true)->pluck('mock_test_id')->unique()->count();

        return [
            'total_tests'           => $totalTests,
            'completed_tests'       => $completedTests,
            'remaining_tests'       => $remainingTests,
            'completion_percentage' => $completionPercentage,
            'remaining_percentage'  => $remainingPercentage,
            'mandatory_target'      => $mandatoryTarget,
            'is_mandatory_met'      => $isMandatoryMet,
            'total_attempts'        => $allAttempts->count(),
            'passed_tests'          => $passedTests,
            'average_score'         => $averageScore,
            'best_score'            => $bestScore,
            'recent_attempts'       => $allAttempts->take(5),
        ];
    }
}
