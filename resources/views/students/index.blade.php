<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">Students</h1>
            <p class="mt-1 text-sm text-gray-500">Browse, search and manage registered students.</p>
        </div>

        <a class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700" href="{{ route('students.create') }}">Add Student</a>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4">
            <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                autocomplete="off"
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none md:max-w-sm"
            >

            <p id="student-message" class="mt-2 text-sm text-red-600" hidden></p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 font-semibold text-gray-600">ID</th>
                        <th class="px-4 py-3 font-semibold text-gray-600">Name</th>
                        <th class="px-4 py-3 font-semibold text-gray-600">Email</th>
                        <th class="px-4 py-3 font-semibold text-gray-600">Phone</th>
                        <th class="px-4 py-3 font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body">
                    {{-- Students will be loaded using Fetch API --}}
                    <tr>
                        <td colspan="5" class="px-4 py-3 text-center text-gray-500">Loading students...</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="flex items-center justify-between gap-3 border-t border-gray-200 p-4">
            <button type="button" id="student-previous" class="cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50" disabled>
                Previous
            </button>

            <span id="student-page" class="text-sm text-gray-600">Page 1</span>

            <button type="button" id="student-next" class="cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50">
                Next
            </button>
        </div>
    </div>

    <script>
        const studentDataUrl = @json(route('students.data'));
        const studentTableBody = document.querySelector('#student-table-body');
        const studentMessage = document.querySelector('#student-message');
        const studentSearch = document.querySelector('#student-search');

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        async function loadStudents(page = 1) {
            const search = studentSearch.value.trim();

            const params = new URLSearchParams({ page: page });

            if (search !== '') {
                params.set('search', search);
            }

            // Cancel the previous request before starting a new one.
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            try {
                const response = await fetch(`${studentDataUrl}?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Server responded with status ${response.status}`);
                }

                const data = await response.json();

                hideStudentMessage();
                studentTableBody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);
                showStudentMessage('Could not load students. Please try again.');
            }
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5" class="px-4 py-3 text-center text-gray-500">No students found.</td>
                    </tr>
                `;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            let studentTableRows = '';

            data.students.forEach(student => {
                studentTableRows += `
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-500">${student.id}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-3">${escapeHtml(student.email)}</td>
                        <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.phone)}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2 whitespace-nowrap">
                                <a class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-100" href="{{ url('/students') }}/${student.id}">View</a>
                                <a class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-700" href="{{ url('/students') }}/${student.id}/edit">Edit</a>
                                <form action="{{ url('/students') }}/${student.id}" method="POST" class="inline" onsubmit="return confirm('Delete this student?')">
                                    <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            // Disable Previous on the first page.
            previousButton.disabled = currentStudentPage === 1;

            // Disable Next on the last page.
            nextButton.disabled = currentStudentPage === lastStudentPage;

            // Display the current page.
            pageLabel.textContent = `Page ${currentStudentPage} of ${lastStudentPage}`;
        }

        function showStudentMessage(message) {
            studentMessage.textContent = message;
            studentMessage.hidden = false;
        }

        function hideStudentMessage() {
            studentMessage.textContent = '';
            studentMessage.hidden = true;
        }

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document
            .querySelector('#student-next')
            .addEventListener('click', function () {
                if (currentStudentPage >= lastStudentPage) {
                    return;
                }

                loadStudents(currentStudentPage + 1);
            });

        document
            .querySelector('#student-previous')
            .addEventListener('click', function () {
                if (currentStudentPage <= 1) {
                    return;
                }

                loadStudents(currentStudentPage - 1);
            });

        studentSearch.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);

            // Searching always starts from page 1.
            studentSearchTimeout = setTimeout(function () {
                loadStudents(1);
            }, 300);
        });
    </script>
</x-layouts.app>
