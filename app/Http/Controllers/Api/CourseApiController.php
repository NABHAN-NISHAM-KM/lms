<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseApiController extends Controller
{
    public function index(Request $r)
    {
        $query = Course::query()->withCount('students');

        // Add search support
        if ($r->filled('q')) {
            $q = $r->input('q');
            $query->where(function ($sq) use ($q) {
                $sq->where('title', 'like', "%{$q}%")
                   ->orWhere('description', 'like', "%{$q}%");
            });
        }

        $courses = $query->get();

        // Return as JSON resource collection
        return CourseResource::collection($courses);
    }
}
