@props(['course' => null])

@csrf

<x-form-input
    name="name"
    label="Course Name"
    :value="$course?->name ?? ''"
    required
/>

<x-form-textarea
    name="description"
    label="Description"
    :value="$course?->description ?? ''"
    required
/>

<x-form-input
    name="duration"
    label="Duration (weeks)"
    type="number"
    min="1"
    :value="$course?->duration ?? ''"
    required
/>

<x-form-input
    name="fee"
    label="Fee"
    type="number"
    min="0"
    step="0.01"
    :value="$course?->fee ?? ''"
    required
/>

<div class="mb-4">
    <label for="difficulty" class="mb-1 block text-sm font-medium text-gray-700">Difficulty</label>
    <select id="difficulty" name="difficulty" required
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none">
        @foreach(['Easy', 'Medium', 'Hard'] as $level)
            <option value="{{ $level }}"
                @selected(old('difficulty', $course?->difficulty ?? '') == $level)>
                {{ $level }}
            </option>
        @endforeach
    </select>

    @error('difficulty')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label for="is_active" class="mb-1 block text-sm font-medium text-gray-700">Active Status</label>
    <select id="is_active" name="is_active" required
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none">
        <option value="1"
            @selected((string) old('is_active', $course?->is_active ?? '1') === '1')>
            Active
        </option>
        <option value="0"
            @selected((string) old('is_active', $course?->is_active ?? '1') === '0')>
            Inactive
        </option>
    </select>

    @error('is_active')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mt-6 flex flex-col gap-3 sm:flex-row">
    <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Save Course</button>

    <a class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100" href="{{ route('courses.index') }}">Cancel</a>
</div>
