@extends('layouts.app')
@section('content')
<div class="container my-5">
    <h1 class="mb-4">Courses list</h1>
    <a href="{{ route('admin.courses.create') }}" class="btn btn-success mb-3">Create New Course</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Price</th>
                <th>Creator</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($courses as $course)
            <tr>
                <td>{{ $course->title }}</td>
                <td>${{ $course->price }}</td>
                <td>{{ $course->creator->name }}</td>
                <td>
                    <a href="{{ route('admin.courses.edit', $course->id) }}" class="btn btn-primary btn-sm">Edit</a>
                    <form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete course?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $courses->links() }}
</div>
@endsection
