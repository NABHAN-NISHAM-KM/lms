<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function enroll(Request $r, Course $course)
    {
        $user = $r->user();
        if (! $user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        if ($user->enrolledCourses()->where('course_id', $course->id)->exists()) {
            return response()->json(['message' => 'Already enrolled'], 200);
        }

        $user->enrolledCourses()->attach($course->id, ['enrolled_at' => now()]);

        return response()->json(['message' => 'Enrolled successfully', 'course_id' => $course->id]);
    }



    public function myCourses(Request $r)
    {
        $courses = $r->user()->enrolledCourses()->paginate(12);
        return view('courses.my', compact('courses'));
    }
}
