@extends('layouts.app')

@section('title', 'Course List')

@section('content')

    <h1>Course List</h1>

    <a href="{{ route('courses.create') }}">Add New Course</a>

    <div class="form-group">
        <label for="course-search">Search Courses</label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody id="course-results">

            @forelse($courses as $course)

                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }}</td>
                    <td>{{ $course->fee }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>

                    <td>
                        <a href="{{ route('courses.show', $course->id) }}">View</a> |

                        <a href="{{ route('courses.edit', $course->id) }}">Edit</a>

                        @include('components.delete-form', [
                            'action' => route('courses.destroy', $course->id)
                        ])
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>

            @endforelse

        </tbody>
    </table>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        const searchUrl = @json(route('courses.search'));
        const csrfToken = @json(csrf_token());

        let searchTimeout;
        let courseController = null;

        // Build a table row for each course.
        function buildTableRow(course) {

            const status = course.is_active ? 'Active' : 'Inactive';

            return `
                <tr>
                    <td>${escapeHTML(course.id)}</td>
                    <td>${escapeHTML(course.name)}</td>
                    <td>${escapeHTML(course.duration)}</td>
                    <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHTML(course.difficulty)}</td>
                    <td>${status}</td>

                    <td>
                        <a href="/courses/${course.id}">View</a> |

                        <a href="/courses/${course.id}/edit">Edit</a>

                        <form action="/courses/${course.id}"
                              method="POST"
                              style="display:inline;"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">

                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        // Escape text before inserting it into HTML.
        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, function(char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }

        // Search courses using Fetch API.
        async function searchCourses(search) {

            // Abort the previous request.
            if (courseController) {
                courseController.abort();
            }

            // Create a new AbortController.
            courseController = new AbortController();

            // Build URLSearchParams.
            const params = new URLSearchParams({
                search: search
            });

            try {

                // Send Fetch request.
                const response = await fetch(
                    `${searchUrl}?${params.toString()}`,
                    {
                        signal: courseController.signal
                    }
                );

                // Check response status.
                if (!response.ok) {
                    throw new Error('Server error: ' + response.status);
                }

                // Convert response to JSON.
                const courses = await response.json();

                // Display results.
                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7">No courses found.</td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML = courses
                    .map(course => buildTableRow(course))
                    .join('');

            } catch (error) {

                // Handle cancelled requests separately.
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Course search failed:', error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7">
                            Unable to load courses. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Debounced search.
        searchInput.addEventListener('input', function() {

            // Clear previous timeout.
            clearTimeout(searchTimeout);

            // Start a new timeout.
            searchTimeout = setTimeout(() => {

                // Search after user stops typing.
                searchCourses(this.value);

            }, 300);

        });
    </script>

@endsection
