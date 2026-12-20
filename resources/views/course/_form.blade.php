<form action="{{ isset($course) ? route('courses.update', $course->id) : route('courses.store') }}"
      method="POST"
      class="space-y-5">

    @csrf

    @if(isset($course))
        @method('PUT')
    @endif

    @include('components.form-input', [
        'name' => 'name',
        'label' => 'Course Name',
        'value' => $course->name ?? '',
        'required' => true
    ])

    @include('components.form-textarea', [
        'name' => 'description',
        'label' => 'Description',
        'value' => $course->description ?? ''
    ])

    @include('components.form-input', [
        'name' => 'duration',
        'label' => 'Duration',
        'value' => $course->duration ?? '',
        'required' => true
    ])

    <div>
        <label for="fee" class="mb-2 block text-sm font-medium text-gray-700">Fee</label>
        <input type="number" id="fee" name="fee" step="0.01" min="0"
            value="{{ old('fee', $course->fee ?? '') }}"
            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
            required>

        @error('fee')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="difficulty" class="mb-2 block text-sm font-medium text-gray-700">Difficulty</label>
        <select id="difficulty" name="difficulty"
            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
            required>
            <option value="Easy" {{ old('difficulty', $course->difficulty ?? '') == 'Easy' ? 'selected' : '' }}>Easy</option>
            <option value="Medium" {{ old('difficulty', $course->difficulty ?? '') == 'Medium' ? 'selected' : '' }}>Medium</option>
            <option value="Hard" {{ old('difficulty', $course->difficulty ?? '') == 'Hard' ? 'selected' : '' }}>Hard</option>
        </select>

        @error('difficulty')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="is_active" class="mb-2 block text-sm font-medium text-gray-700">Status</label>
        <select id="is_active" name="is_active"
            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
            required>
            <option value="1" {{ (string) old('is_active', isset($course) ? (int) $course->is_active : '1') === '1' ? 'selected' : '' }}>Active</option>
            <option value="0" {{ (string) old('is_active', isset($course) ? (int) $course->is_active : '1') === '0' ? 'selected' : '' }}>Inactive</option>
        </select>

        @error('is_active')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-wrap gap-3 pt-2">
        <button type="submit"
            class="rounded-lg bg-blue-600 px-5 py-2.5 font-medium text-white hover:bg-blue-700 transition">
            {{ isset($course) ? 'Update Course' : 'Save Course' }}
        </button>

        <a href="{{ route('courses.index') }}"
            class="rounded-lg bg-gray-200 px-5 py-2.5 font-medium text-gray-700 hover:bg-gray-300 transition">
            Back to Course List
        </a>
    </div>
</form>
