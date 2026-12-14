@extends('layouts.app')

@section('title', 'Courses')

@section('content')

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}">Create Course</a>

    <div class="form-group"><label for="course-search">Search Courses</label> <input type="search" id="course-search" placeholder="Search by course name..."></div>
<table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }}</td>
                    <td>{{ number_format((float) $course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>

                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>

                        <a href="{{ route('courses.edit', $course) }}">Edit</a>

                        <form
                            action="{{ route('courses.destroy', $course) }}"
                            method="POST"
                            style="display:inline"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit">Delete</button>
                        </form>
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
let searchTimeout;
let courseController = null;

function escapeHtml(value) {
    return String(value ?? '')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
}

function showCourseMessage(message) {
    courseResults.innerHTML = `<tr><td colspan="7">${message}</td></tr>`;
}

async function searchCourses(search) {
    if (courseController) courseController.abort();
    courseController = new AbortController();

    try {
        const params = new URLSearchParams({ search });
        const response = await fetch(`/courses/search?${params}`, {
            headers: { 'Accept': 'application/json' },
            signal: courseController.signal
        });

        if (!response.ok) {
            throw new Error(`Server error: ${response.status}`);
        }

        const courses = await response.json();

        if (courses.length === 0) {
            showCourseMessage('No courses found.');
            return;
        }

        courseResults.innerHTML = courses.map(buildTableRow).join('');
    } catch (error) {
        if (error.name === 'AbortError') return;
        console.error(error);
        showCourseMessage('Could not load courses. Please try again.');
    }
}

searchInput.addEventListener('input', function () {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => searchCourses(this.value), 300);
});

function buildTableRow(course) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    return `
        <tr>
            <td>${course.id}</td>
            <td>${escapeHtml(course.name)}</td>
            <td>${escapeHtml(course.duration)}</td>
            <td>${Number(course.fee).toLocaleString("en-US", {minimumFractionDigits: 2})}</td>
            <td>${escapeHtml(course.difficulty)}</td>
                <td>${course.is_active ? "Yes" : "No"}</td>
            <td>
                <a href="/courses/${course.id}">View</a>
                <a href="/courses/${course.id}/edit">Edit</a>
                <form action="/courses/${course.id}" method="POST" class="inline-form"
                      onsubmit="return confirm('Are you sure you want to delete this record?')">
                    <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn">Delete</button>
                </form>
            </td>
        </tr>
    `;
}
</script>

@endsection