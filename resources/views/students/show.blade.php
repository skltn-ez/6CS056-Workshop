<x-layouts.app title="Student Details">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">Student Details</h1>
        <p class="mt-1 text-sm text-gray-500">Full information for this student.</p>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <dl class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-gray-500">Name</dt>
                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $student->name }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Email</dt>
                <dd class="mt-1 text-lg font-semibold break-all text-gray-900">{{ $student->email }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Phone</dt>
                <dd class="mt-1 text-gray-900">{{ $student->phone }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Address</dt>
                <dd class="mt-1 text-gray-900">{{ $student->address ?? 'Not provided' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Date of Birth</dt>
                <dd class="mt-1 text-gray-900">{{ $student->date_of_birth?->format('d M Y') ?? 'Not provided' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Age</dt>
                <dd class="mt-1 text-gray-900">{{ $student->age ?? 'Not available' }}</dd>
            </div>
        </dl>
    </div>

    <div class="mt-6 flex flex-col gap-3 sm:flex-row">
        <a class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700" href="{{ route('students.edit', $student) }}">Edit Student</a>
        <a class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100" href="{{ route('students.index') }}">Back</a>
    </div>
</x-layouts.app>
