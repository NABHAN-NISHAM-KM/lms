@extends('layouts.app')

@section('title', 'My Courses')

@section('content')
<div class="container my-5">
    <h1 class="mb-4">My Courses</h1>

    <div class="row g-4">
        @forelse($courses as $course)
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $course->title }}</h5>
                        <p class="card-text">Price: ${{ $course->price }}</p>
                        <a href="{{ route('courses.show', $course->id) }}" class="btn btn-primary mt-auto">View</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">You have not enrolled in any courses yet.</p>
        @endforelse
    </div>
</div>
@endsection
