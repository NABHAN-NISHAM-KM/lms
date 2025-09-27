<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseViewController extends Controller
{
    public function index(Request $r)
    {
        $query = Course::query();
        if ($r->filled('q')) {
            $q = $r->input('q');
            $query->where(function ($sq) use ($q) {
                $sq->where('title', 'like', "%{$q}%")->orWhere('description', 'like', "%{$q}%");
            });
        }
        $courses = $query->paginate(12);
        return view('courses.index', compact('courses'));
    }

    public function show(Course $course)
    {
        $user = Auth::user();

        $isEnrolled = false;

        if ($user) {
            $user = User::with('enrolledCourses')->find($user->id);

            $isEnrolled = $user->enrolledCourses->contains($course->id);
        }

        return view('courses.show', compact('course', 'isEnrolled'));
    }
}
