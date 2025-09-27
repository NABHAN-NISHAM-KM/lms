<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::latest()->paginate(10);
        return view('admin.courses.index', compact('courses'));
    }


    public function create()
    {
        return view('admin.courses.create');
    }


    public function store(Request $r)
    {
        $data = $r->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0'
        ]);
        $data['created_by'] = $r->user()->id;
        Course::create($data);
        return redirect()->route('admin.courses.index')->with('success', 'Course created');
    }


    public function edit(Course $course)
    {
        return view('admin.courses.edit', compact('course'));
    }


    public function update(Request $r, Course $course)
    {
        $data = $r->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0'
        ]);
        $course->update($data);
        return redirect()->route('admin.courses.index')->with('success', 'Updated');
    }


    public function destroy(Course $course)
    {
        $course->delete();
        return back()->with('success', 'Deleted');
    }
}
