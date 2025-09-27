document.addEventListener('DOMContentLoaded', function() {
    const coursesContainer = document.getElementById('coursesContainer');
    const searchInput = document.getElementById('searchInput');

    // Load courses initially
    fetchCourses();

    // Search input event
    searchInput.addEventListener('input', () => {
        fetchCourses(searchInput.value);
    });

    // Function to fetch courses
    function fetchCourses(query = '') {
        let url = '/api/courses';
        if (query) url += `?q=${encodeURIComponent(query)}`;

        axios.get(url, {
            headers: {
                'Authorization': 'Bearer ' + localStorage.getItem('api_token') // Set API token
            }
        })
        .then(response => {
            renderCourses(response.data.data);
        })
        .catch(err => {
            console.error(err);
            coursesContainer.innerHTML = `<p class="text-danger">Failed to load courses.</p>`;
        });
    }

    // Function to render courses
    function renderCourses(courses) {
        coursesContainer.innerHTML = '';

        if (courses.length === 0) {
            coursesContainer.innerHTML = '<p class="text-muted">No courses found.</p>';
            return;
        }

        courses.forEach(course => {
            const courseCard = document.createElement('div');
            courseCard.classList.add('col-md-4');
            courseCard.innerHTML = `
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">${course.title}</h5>
                        <p class="card-text">Price: $${course.price}</p>
                        <p class="card-text">Enrolled Students: ${course.enrolled_students}</p>
                        <button class="btn ${course.is_enrolled ? 'btn-secondary' : 'btn-primary'} mt-auto"
                            ${course.is_enrolled ? 'disabled' : ''}
                            onclick="enrollCourse(${course.id}, this)">
                            ${course.is_enrolled ? 'Enrolled' : 'Enroll'}
                        </button>
                    </div>
                </div>
            `;
            coursesContainer.appendChild(courseCard);
        });
    }
});

// Function to enroll in a course
function enrollCourse(courseId, button) {
    axios.post(`/courses/${courseId}/enroll`, {}, {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(res => {
        button.innerText = 'Enrolled';
        button.classList.remove('btn-primary');
        button.classList.add('btn-secondary');
        button.disabled = true;

        window.location.href = '/courses/my';
    })
    .catch(err => {
        console.error(err);
        alert('Enrollment failed.');
    });
}
