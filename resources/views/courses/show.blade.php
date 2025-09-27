@extends('layouts.app')

@section('title', $course->title)

@section('content')
<div class="container my-5">
    <a href="{{ route('courses.index') }}" class="btn btn-secondary mb-4">Back to Courses</a>

    <div class="card">
        <div class="card-body">
            <h2 class="card-title">{{ $course->title }}</h2>
            <p class="card-text">{{ $course->description }}</p>
            <p class="card-text">Price: ${{ $course->price }}</p>
            <p class="card-text">Enrolled Students: {{ $course->students()->count() }}</p>

            <button class="btn {{ $isEnrolled ? 'btn-secondary' : 'btn-primary' }}"
                    {{ $isEnrolled ? 'disabled' : '' }}
                    id="enrollBtn">
                {{ $isEnrolled ? 'Enrolled' : 'Enroll' }}
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
document.getElementById('enrollBtn')?.addEventListener('click', function() {
    const btn = this;
    axios.post('/courses/{{ $course->id }}/enroll', {}, {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    }).then(res => {
        btn.innerText = 'Enrolled';
        btn.classList.remove('btn-primary');
        btn.classList.add('btn-secondary');
        btn.disabled = true;
        alert('Enrolled successfully!');
    }).catch(err => {
        console.error(err);
        alert('Enrollment failed.');
    });
});
</script>
@endsection
