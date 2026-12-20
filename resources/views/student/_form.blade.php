<form action="{{ isset($student) ? route('students.update', $student->id) : route('students.store') }}"
      method="POST"
      class="space-y-5">

    @csrf

    @if(isset($student))
        @method('PUT')
    @endif

    @include('components.form-input', [
        'name' => 'name',
        'label' => 'Name',
        'value' => $student->name ?? '',
        'required' => true
    ])

    @include('components.form-input', [
        'name' => 'email',
        'label' => 'Email',
        'type' => 'email',
        'value' => $student->email ?? '',
        'required' => true
    ])

    @include('components.form-input', [
        'name' => 'phone',
        'label' => 'Phone',
        'value' => $student->phone ?? '',
        'required' => true
    ])

    @include('components.form-textarea', [
        'name' => 'address',
        'label' => 'Address',
        'value' => $student->address ?? ''
    ])

    @include('components.form-input', [
        'name' => 'date_of_birth',
        'label' => 'Date of Birth',
        'type' => 'date',
        'value' => isset($student) && $student->date_of_birth
            ? $student->date_of_birth->format('Y-m-d')
            : ''
    ])

    <div class="flex flex-wrap gap-3 pt-2">
        <button type="submit"
            class="rounded-lg bg-blue-600 px-5 py-2.5 font-medium text-white hover:bg-blue-700 transition">
            {{ isset($student) ? 'Update Student' : 'Save Student' }}
        </button>

        <a href="{{ route('students.index') }}"
            class="rounded-lg bg-gray-200 px-5 py-2.5 font-medium text-gray-700 hover:bg-gray-300 transition">
            Back to Student List
        </a>
    </div>
</form>
