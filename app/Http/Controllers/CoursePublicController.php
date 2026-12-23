<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\State;
use Illuminate\Http\Request;

class CoursePublicController extends Controller
{
    public function index(Request $request)
    {
        $categories = CourseCategory::where('status', true)->orderBy('name')->get();
        $query = Course::with('category')->where('status', true);
        $selectedCategory = null;

        if ($request->filled('category')) {
            $rawCat = trim((string) $request->input('category'));
            $selectedCategory = CourseCategory::where('slug', $rawCat)->first();

            if ($selectedCategory) {
                $query->where('category_id', $selectedCategory->id);
            } else {
                $slugLike = \Illuminate\Support\Str::slug($rawCat);
                $matchedCategoryIds = CourseCategory::where('status', true)
                    ->where(function ($q) use ($rawCat, $slugLike) {
                        $q->where('name', 'like', "%{$rawCat}%")
                          ->orWhere('slug', 'like', "%{$slugLike}%");
                    })
                    ->pluck('id');

                if ($matchedCategoryIds->isNotEmpty()) {
                    $selectedCategory = CourseCategory::find($matchedCategoryIds->first());
                    $query->whereIn('category_id', $matchedCategoryIds);
                } else {
                    // Fallback: match course/category text if header link uses a broad group label
                    $query->where(function ($q) use ($rawCat) {
                        $q->where('course_name', 'like', "%{$rawCat}%")
                          ->orWhere('course_code', 'like', "%{$rawCat}%")
                          ->orWhere('syllabus', 'like', "%{$rawCat}%")
                          ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', "%{$rawCat}%"));
                    });
                }
            }
        }

        if ($request->filled('search')) {
            $s = trim((string) $request->input('search'));
            $query->where(function ($q) use ($s) {
                $q->where('course_name', 'like', "%{$s}%")
                  ->orWhere('course_code', 'like', "%{$s}%")
                  ->orWhere('syllabus', 'like', "%{$s}%")
                  ->orWhere('eligibility', 'like', "%{$s}%")
                  ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', "%{$s}%"));
            });
        }

        $courses = $query->orderBy('course_code')->paginate(9)->withQueryString();
        $selectedCategorySlug = $selectedCategory?->slug ?? $request->input('category');

        return view('pages.courses.index', compact('courses', 'categories', 'selectedCategorySlug'));
    }

    public function show($slug)
    {
        $course = Course::with(['category', 'subjects'])->where('slug', $slug)->firstOrFail();
        $relatedCourses = Course::where('category_id', $course->category_id)
            ->where('id', '!=', $course->id)
            ->where('status', true)
            ->take(4)
            ->get();
        $states = State::where('status', true)->orderBy('name')->get();

        return view('pages.courses.show', compact('course', 'relatedCourses', 'states'));
    }
}
