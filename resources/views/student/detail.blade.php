@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Student Details</h1>
            <p class="mt-1 text-sm text-gray-500">View information about this student.</p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div>
                    <p class="text-sm font-medium text-gray-500">Student ID</p>
                    <p class="mt-1 text-gray-900">{{ $student->id }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Name</p>
                    <p class="mt-1 font-semibold text-gray-900">{{ $student->name }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Email</p>
                    <p class="mt-1 break-words text-gray-900">{{ $student->email }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Phone</p>
                    <p class="mt-1 text-gray-900">{{ $student->phone }}</p>
                </div>

                <div class="sm:col-span-2">
                    <p class="text-sm font-medium text-gray-500">Address</p>
                    <p class="mt-1 text-gray-900">{{ $student->address ?: 'Not provided' }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Date of Birth</p>
                    <p class="mt-1 text-gray-900">
                        {{ $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : 'Not provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Age</p>
                    <p class="mt-1 text-gray-900">{{ $student->age ?? 'Not available' }}</p>
                </div>

            </div>

            <div class="mt-8 border-t border-gray-200 pt-5">
                <a href="{{ route('students.index') }}"
                   class="inline-block rounded-lg bg-gray-200 px-5 py-2.5 font-medium text-gray-700 transition hover:bg-gray-300">
                    Back to Student List
                </a>
            </div>
        </div>
    </div>
@endsection