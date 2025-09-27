@extends('layouts.app')

@section('title', 'All Courses')

@section('content')
<div class="container my-5">
    <h1 class="mb-4">Courses</h1>

    <!-- Search Bar -->
    <div class="mb-4">
        <input type="text" id="searchInput" class="form-control" placeholder="Search courses...">
    </div>

    <!-- Courses List -->
    <div id="coursesContainer" class="row g-4">
        <!-- Courses will be loaded here dynamically -->
    </div>
</div>
@endsection

@section('scripts')
    <!-- Axios for API calls -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <!-- External JS for handling courses -->
    <script src="{{ asset('js/courses.js') }}"></script>
@endsection
