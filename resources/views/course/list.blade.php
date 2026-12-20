@extends('layouts.app')

@section('title', 'Course List')

@section('content')

    <div class="space-y-6">

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Course List</h1>
                <p class="mt-1 text-sm text-gray-500">Manage and view available courses.</p>
            </div>

            <a href="{{ route('courses.create') }}"
               class="inline-block rounded-lg bg-blue-600 px-5 py-2.5 text-center font-medium text-white hover:bg-blue-700 transition">
                + Add New Course
            </a>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

            <div class="mb-5">
                <label for="course-search" class="mb-2 block text-sm font-medium text-gray-700">
                    Search Courses
                </label>

                <input
                    type="search"
                    id="course-search"
                    placeholder="Search by course name..."
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                >
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[750px] text-left text-sm text-gray-700">

                    <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                        <tr>
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Duration</th>
                            <th class="px-4 py-3">Fee</th>
                            <th class="px-4 py-3">Difficulty</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Action</th>
                        </tr>
                    </thead>

                    <tbody id="course-results" class="divide-y divide-gray-200">

                        @forelse($courses as $course)

                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">{{ $course->id }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                                <td class="px-4 py-3">{{ $course->duration }}</td>
                                <td class="px-4 py-3">Rs. {{ $course->fee }}</td>
                                <td class="px-4 py-3">{{ $course->difficulty }}</td>
                                <td class="px-4 py-3">
                                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                                </td>

                                <td class="px-4 py-3 whitespace-nowrap">
                                    <a class="text-blue-600 hover:underline"
                                       href="{{ route('courses.show', $course->id) }}">View</a>

                                    <a class="ml-2 text-green-600 hover:underline"
                                       href="{{ route('courses.edit', $course->id) }}">Edit</a>

                                    @include('components.delete-form', [
                                        'action' => route('courses.destroy', $course->id)
                                    ])
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                    No courses found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        const searchUrl = @json(route('courses.search'));
        const csrfToken = @json(csrf_token());

        let searchTimeout;
        let courseController = null;

        function buildTableRow(course) {

            const status = course.is_active ? 'Active' : 'Inactive';

            return `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">${escapeHTML(course.id)}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHTML(course.name)}</td>
                    <td class="px-4 py-3">${escapeHTML(course.duration)}</td>
                    <td class="px-4 py-3">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3">${escapeHTML(course.difficulty)}</td>
                    <td class="px-4 py-3">${status}</td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        <a class="text-blue-600 hover:underline" href="/courses/${course.id}">View</a>

                        <a class="ml-2 text-green-600 hover:underline" href="/courses/${course.id}/edit">Edit</a>

                        <form action="/courses/${course.id}"
                              method="POST"
                              class="inline"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">

                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit" class="ml-2 text-red-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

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

        async function searchCourses(search) {

            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            const params = new URLSearchParams({
                search: search
            });

            try {

                const response = await fetch(
                    `${searchUrl}?${params.toString()}`,
                    {
                        signal: courseController.signal
                    }
                );

                if (!response.ok) {
                    throw new Error('Server error: ' + response.status);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML = courses
                    .map(course => buildTableRow(course))
                    .join('');

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Course search failed:', error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-red-600">
                            Unable to load courses. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        searchInput.addEventListener('input', function() {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);

        });
    </script>

@endsection
