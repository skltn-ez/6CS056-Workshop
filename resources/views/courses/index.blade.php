<x-layouts.app title="Courses">
    <h1>Courses</h1>

    <a class="btn" href="{{ route('courses.create') }}">Add Course</a>

    <div class="form-group">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            autocomplete="off"
        >
    </div>

    <p id="course-message" class="error" hidden></p>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a> |
                        <a href="{{ route('courses.edit', $course) }}">Edit</a> |

                        <x-delete-form
                            :action="route('courses.destroy', $course)"
                            message="Delete this course?"
                        />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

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
                            <td colspan="6">No courses found.</td>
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
                <tr>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${escapeHtml(course.duration)} weeks</td>
                    <td>${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Active' : 'Inactive'}</td>
                    <td>
                        <a href="{{ url('/courses') }}/${course.id}">View</a> |
                        <a href="{{ url('/courses') }}/${course.id}/edit">Edit</a> |
                        <form action="{{ url('/courses') }}/${course.id}" method="POST" class="inline" onsubmit="return confirm('Delete this course?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn danger">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>
