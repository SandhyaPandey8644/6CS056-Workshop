<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    private function rules($id = null)
    {
        return [
            'name' => 'required',
            'email' => 'required|email|unique:students,email,' . $id,
            'phone' => 'required',
            'address' => 'nullable',
            'date_of_birth' => 'nullable|date',
        ];
    }

    // Display the Student page only.
    public function index()
    {
        return view('student.list');
    }

    // Retrieve, search and paginate students.
    public function data(Request $request)
    {
        // Get the search term.
        $search = $request->input('search', '');

        // Get the requested page.
        $page = max(1, (int) $request->input('page', 1));

        // Set the number of students per page.
        $perPage = 10;

        // Create a Student query.
        $query = Student::query();

        // Apply search condition.
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }

        // Get the total number of matching students.
        $totalStudents = $query->count();

        // Calculate the last page.
        $lastPage = max(1, (int) ceil($totalStudents / $perPage));

        // Retrieve students for the requested page.
        $students = $query
            ->orderBy('id')
            ->take($perPage)
            ->skip(($page - 1) * $perPage)
            ->get();

        // Return students and pagination information as JSON.
        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage,
        ]);
    }

    public function create()
    {
        return view('student.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student added successfully!');
    }

    public function show(Student $student)
    {
        return view('student.detail', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('student.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate($this->rules($student->id));

        $student->update($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}
