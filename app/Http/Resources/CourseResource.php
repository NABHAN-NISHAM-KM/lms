<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        $user = $request->user();
        $isEnrolled = false;
        if ($user) {
            $isEnrolled = $user->enrolledCourses()->where('course_id', $this->id)->exists();
        }


        return [
            'id' => $this->id,
            'title' => $this->title,
            'price' => (float) $this->price,
            'enrolled_students' => $this->students_count ?? $this->students()->count(),
            'is_enrolled' => $isEnrolled,
        ];
    }
}
