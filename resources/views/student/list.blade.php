@extends('layouts.app')

@section('title', 'Student List')

@section('content')

<div class="space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Student List</h1>
            <p class="mt-1 text-sm text-gray-500">Manage and view registered students.</p>
        </div>

        <a href="{{ route('students.create') }}"
           class="rounded-lg bg-blue-600 px-5 py-2.5 text-center font-medium text-white hover:bg-blue-700 transition">
            + Add New Student
        </a>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

        <div class="mb-5">
            <label for="student-search" class="mb-2 block text-sm font-medium text-gray-700">
                Search Students
            </label>

            <input
                type="search"
                id="student-search"
                placeholder="Search by name, email or phone..."
                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] text-left text-sm text-gray-700">

                <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3">Action</th>
                    </tr>
                </thead>

                <tbody id="student-table-body" class="divide-y divide-gray-200">
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                            Loading students...
                        </td>
                    </tr>
                </tbody>

            </table>
        </div>

        <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-gray-200 pt-4">

            <button type="button" id="previous-page"
                class="rounded-lg bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300 disabled:cursor-not-allowed disabled:opacity-50">
                Previous
            </button>

            <span id="page-info" class="text-sm font-medium text-gray-600">
                Page 1
            </span>

            <button type="button" id="next-page"
                class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">
                Next
            </button>

        </div>
    </div>
</div>

<script>
    const dataUrl = @json(route('students.data'));
    const showUrl = @json(route('students.show', ['student' => '__ID__']));
    const editUrl = @json(route('students.edit', ['student' => '__ID__']));
    const deleteUrl = @json(route('students.destroy', ['student' => '__ID__']));
    const csrfToken = @json(csrf_token());

    const searchInput = document.getElementById('student-search');
    const tableBody = document.getElementById('student-table-body');
    const previousButton = document.getElementById('previous-page');
    const nextButton = document.getElementById('next-page');
    const pageInfo = document.getElementById('page-info');

    let currentPage = 1;
    let lastPage = 1;
    let searchTimer;

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (character) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[character];
        });
    }

    async function loadStudents() {
        tableBody.innerHTML = '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Loading students...</td></tr>';

        const params = new URLSearchParams({
            search: searchInput.value,
            page: currentPage
        });

        try {
            const response = await fetch(dataUrl + '?' + params.toString());

            if (!response.ok) {
                throw new Error('Unable to load students.');
            }

            const data = await response.json();

            currentPage = data.current_page;
            lastPage = data.last_page;

            if (data.students.length === 0) {
                tableBody.innerHTML =
                    '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td></tr>';
            } else {
                tableBody.innerHTML = data.students.map(function (student) {
                    const id = encodeURIComponent(student.id);

                    return `
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">${escapeHTML(student.id)}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">${escapeHTML(student.name)}</td>
                            <td class="px-4 py-3">${escapeHTML(student.email)}</td>
                            <td class="px-4 py-3">${escapeHTML(student.phone)}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <a class="text-blue-600 hover:underline" href="${showUrl.replace('__ID__', id)}">View</a>
                                <a class="ml-2 text-green-600 hover:underline" href="${editUrl.replace('__ID__', id)}">Edit</a>

                                <form action="${deleteUrl.replace('__ID__', id)}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this student?')">
                                    <input type="hidden" name="_token" value="${csrfToken}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="ml-2 text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    `;
                }).join('');
            }

            pageInfo.textContent = `Page ${currentPage} of ${lastPage}`;

            previousButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= lastPage;

        } catch (error) {
            tableBody.innerHTML =
                '<tr><td colspan="5" class="px-4 py-6 text-center text-red-600">Error loading students. Please try again.</td></tr>';

            console.error(error);
        }
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);

        searchTimer = setTimeout(function () {
            currentPage = 1;
            loadStudents();
        }, 300);
    });

    previousButton.addEventListener('click', function () {
        if (currentPage > 1) {
            currentPage--;
            loadStudents();
        }
    });

    nextButton.addEventListener('click', function () {
        if (currentPage < lastPage) {
            currentPage++;
            loadStudents();
        }
    });

    loadStudents();
</script>

@endsection
