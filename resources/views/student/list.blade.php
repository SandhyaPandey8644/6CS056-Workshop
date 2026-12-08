@extends('layouts.app')

@section('title', 'Student List')

@section('content')

<h1>Student List</h1>

<a href="{{ route('students.create') }}">Add New Student</a>

<div class="form-group" style="margin-top: 20px;">
    <label for="student-search">Search Students</label>
    <input
        type="search"
        id="student-search"
        placeholder="Search by name, email or phone..."
    >
</div>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody id="student-table-body">
        <tr>
            <td colspan="5">Loading students...</td>
        </tr>
    </tbody>
</table>

<div style="margin-top: 20px;">
    <button type="button" id="previous-page">Previous</button>
    <span id="page-info">Page 1</span>
    <button type="button" id="next-page">Next</button>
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
        tableBody.innerHTML = '<tr><td colspan="5">Loading students...</td></tr>';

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
                    '<tr><td colspan="5">No students found.</td></tr>';
            } else {
                tableBody.innerHTML = data.students.map(function (student) {
                    const id = encodeURIComponent(student.id);

                    return `
                        <tr>
                            <td>${escapeHTML(student.id)}</td>
                            <td>${escapeHTML(student.name)}</td>
                            <td>${escapeHTML(student.email)}</td>
                            <td>${escapeHTML(student.phone)}</td>
                            <td>
                                <a href="${showUrl.replace('__ID__', id)}">View</a> |
                                <a href="${editUrl.replace('__ID__', id)}">Edit</a>

                                <form action="${deleteUrl.replace('__ID__', id)}"
                                      method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('Are you sure you want to delete this student?')">
                                    <input type="hidden" name="_token" value="${csrfToken}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit">Delete</button>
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
                '<tr><td colspan="5">Error loading students. Please try again.</td></tr>';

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
