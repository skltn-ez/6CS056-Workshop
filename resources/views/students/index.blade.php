<x-layouts.app title="Students">
    <h1>Students</h1>

    <a class="btn" href="{{ route('students.create') }}">Add Student</a>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
            autocomplete="off"
        >
    </div>

    <p id="student-message" class="error" hidden></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
            <tr>
                <td colspan="5">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <div id="student-pagination">
        <button type="button" id="student-previous" class="btn secondary" disabled>
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button type="button" id="student-next" class="btn secondary">
            Next
        </button>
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
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            let studentTableRows = '';

            data.students.forEach(student => {
                studentTableRows += `
                    <tr>
                        <td>${student.id}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td>
                            <a href="{{ url('/students') }}/${student.id}">View</a> |
                            <a href="{{ url('/students') }}/${student.id}/edit">Edit</a> |
                            <form action="{{ url('/students') }}/${student.id}" method="POST" class="inline" onsubmit="return confirm('Delete this student?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn danger">Delete</button>
                            </form>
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
