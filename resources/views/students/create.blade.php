<x-layouts.app title="Add Student">
    <div class="w-full md:mx-auto md:max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900 md:text-3xl">Add Student</h1>

        <form method="POST" action="{{ route('students.store') }}"
              class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <x-students.form />
        </form>
    </div>
</x-layouts.app>
