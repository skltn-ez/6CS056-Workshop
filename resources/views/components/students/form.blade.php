@props(['student' => null])

@csrf

<x-form-input
    name="name"
    label="Name"
    :value="$student?->name ?? ''"
    required
/>

<x-form-input
    name="email"
    label="Email"
    type="email"
    :value="$student?->email ?? ''"
    required
/>

<x-form-input
    name="phone"
    label="Phone"
    :value="$student?->phone ?? ''"
    required
/>

<x-form-textarea
    name="address"
    label="Address"
    :value="$student?->address ?? ''"
/>

<x-form-input
    name="date_of_birth"
    label="Date of Birth"
    type="date"
    :value="$student?->date_of_birth?->format('Y-m-d') ?? ''"
/>

<div class="mt-6 flex flex-col gap-3 sm:flex-row">
    <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Save Student</button>

    <a class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100" href="{{ route('students.index') }}">Cancel</a>
</div>
