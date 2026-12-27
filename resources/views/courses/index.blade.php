<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Browse, search and manage the training courses.</p>
        </div>

        <a class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700" href="{{ route('courses.create') }}">Add Course</a>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4">
            <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                autocomplete="off"
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none md:max-w-sm"
            >

            <p id="course-message" class="mt-2 text-sm text-red-600" hidden></p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 font-semibold text-gray-600">Name</th>
                        <th class="px-4 py-3 font-semibold text-gray-600">Duration</th>
                        <th class="px-4 py-3 font-semibold text-gray-600">Fee</th>
                        <th class="px-4 py-3 font-semibold text-gray-600">Difficulty</th>
                        <th class="px-4 py-3 font-semibold text-gray-600">Status</th>
                        <th class="px-4 py-3 font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results">
                    @forelse($courses as $course)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $course->duration }} weeks</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3">{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2 whitespace-nowrap">
                                    <a class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-100" href="{{ route('courses.show', $course) }}">View</a>
                                    <a class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-700" href="{{ route('courses.edit', $course) }}">Edit</a>

                                    <x-delete-form
                                        :action="route('courses.destroy', $course)"
                                        message="Delete this course?"
                                    />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-3 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseMessage = document.querySelector('#course-message');
        const courseSearchUrl = @json(route('courses.search'));

        let searchTimeout;
        let courseController = null;

        async function searchCourses(search) {
            // Cancel the previous request so an older response
            // cannot overwrite newer results.
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            const params = new URLSearchParams({ search: search });

            try {
                const response = await fetch(`${courseSearchUrl}?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: courseController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Server responded with status ${response.status}`);
                }

                const courses = await response.json();

                hideCourseMessage();

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="6" class="px-4 py-3 text-center text-gray-500">No courses found.</td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);
                showCourseMessage('Could not load courses. Please try again.');
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            const search = this.value.trim();

            searchTimeout = setTimeout(function () {
                searchCourses(search);
            }, 300);
        });

        function showCourseMessage(message) {
            courseMessage.textContent = message;
            courseMessage.hidden = false;
        }

        function hideCourseMessage() {
            courseMessage.textContent = '';
            courseMessage.hidden = true;
        }

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            return `
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(course.duration)} weeks</td>
                    <td class="px-4 py-3 whitespace-nowrap">${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3">${course.is_active ? 'Active' : 'Inactive'}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2 whitespace-nowrap">
                            <a class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-100" href="{{ url('/courses') }}/${course.id}">View</a>
                            <a class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-700" href="{{ url('/courses') }}/${course.id}/edit">Edit</a>
                            <form action="{{ url('/courses') }}/${course.id}" method="POST" class="inline" onsubmit="return confirm('Delete this course?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>
