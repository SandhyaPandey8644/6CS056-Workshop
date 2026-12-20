<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    private function rules()
    {
        return [
            'name' => 'required',
            'description' => 'nullable',
            'duration' => 'required',
            'fee' => 'required|numeric|min:0',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'is_active' => 'required|boolean',
        ];
    }

    // Display courses belonging to the logged-in user.
    // Admin can view all courses.
    public function index(Request $request)
    {
        $courses = $request->user()->role === 'admin'
            ? Course::latest()->get()
            : $request->user()->courses()->latest()->get();

        return view('course.list', compact('courses'));
    }

    // Search courses using Fetch API.
    public function search(Request $request)
    {
        // Extract the search parameter.
        $search = $request->input('search', '');

        // Build the course query.
        // Admin can search all courses.
        if ($request->user()->role === 'admin') {
            $query = Course::query();
        } else {
            // Normal users can search only their own courses.
            $query = $request->user()->courses();
        }

        // Search courses whose names contain the search term.
        $courses = $query
            ->where('name', 'like', '%' . $search . '%')
            ->latest()
            ->get();

        // Return matching courses as JSON.
        return response()->json($courses);
    }

    // Show course creation form.
    public function create()
    {
        return view('course.create');
    }

    // Create a course for the currently authenticated user.
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $request->user()->courses()->create($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course added successfully!');
    }

    // Display a particular course.
    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', compact('course'));
    }

    // Show course editing form.
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', compact('course'));
    }

    // Update a course.
    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $validated = $request->validate($this->rules());

        $course->update($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully!');
    }

    // Delete a course.
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }
}
