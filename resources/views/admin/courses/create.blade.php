@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h1 class="mb-4">{{ isset($course) ? 'Edit Course' : 'Create Course' }}</h1>

    <form action="{{ isset($course) ? route('admin.courses.update', $course->id) : route('admin.courses.store') }}" method="POST">
        @csrf
        @if(isset($course))
            @method('PUT')
        @endif

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ $course->title ?? old('title') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4">{{ $course->description ?? old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" step="0.01" name="price" class="form-control" value="{{ $course->price ?? old('price') }}" required>
        </div>

        <button class="btn btn-success">{{ isset($course) ? 'Update' : 'Create' }}</button>
    </form>
</div>
@endsection
