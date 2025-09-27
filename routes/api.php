<?php

use App\Http\Controllers\Api\CourseApiController;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth:sanctum', 'log.api'])->get('/courses', [CourseApiController::class, 'index']);
