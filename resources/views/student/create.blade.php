@extends('layouts.app')

@section('title', 'Add Student')

@section('content')

    <div class="mx-auto max-w-3xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <h1 class="mb-6 text-2xl font-bold text-gray-800">
            Register New Student
        </h1>

        @include('student._form')

    </div>

@endsection
