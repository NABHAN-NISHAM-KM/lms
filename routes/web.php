<?php

use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Api\CourseApiController;
use App\Http\Controllers\CourseViewController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth'])->group(function () {
    Route::get('/courses/my', [EnrollmentController::class, 'myCourses'])->name('courses.my');
    Route::post('/courses/{course}/enroll', [EnrollmentController::class, 'enroll'])->name('courses.enroll');
});


// public course listing
Route::get('/courses', [CourseViewController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseViewController::class, 'show'])->name('courses.show');
Route::get('/api/courses', [CourseApiController::class, 'index'])->name('courses.api.index');


// admin panel
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('courses', AdminCourseController::class);
});

require __DIR__ . '/auth.php';
