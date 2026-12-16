<x-layouts.app title="Students">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-500">Browse registered students, search by name, and navigate pages.</p>
        </div>

        <a href="{{ route('students.create') }}"
            class="inline-flex justify-center items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 whitespace-nowrap">
            Create Student
        </a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="p-4 border-b border-gray-200">
            <label for="student-search" class="block text-sm font-medium text-gray-700 mb-1">Search Students</label>
            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                class="block w-full md:max-w-sm rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead class="bg-gray-50 border-b border-gray-200 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">ID</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Email</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Phone</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body" class="divide-y divide-gray-200">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="flex items-center justify-between gap-4 px-4 py-3 border-t border-gray-200 bg-gray-50">
            <button
                type="button"
                id="student-previous"
                disabled
                class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:bg-gray-300 disabled:text-gray-500 disabled:cursor-not-allowed cursor-pointer"
            >
                Previous
            </button>

            <span id="student-page" class="text-sm font-medium text-gray-700">
                Page 1
            </span>

            <button
                type="button"
                id="student-next"
                class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:bg-gray-300 disabled:text-gray-500 disabled:cursor-not-allowed cursor-pointer"
            >
                Next
            </button>
        </div>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            const search = document.querySelector("#student-search").value;
            const params = new URLSearchParams();

            if (search) {
                params.set("search", search);
            }

            params.set("page", page);

            try {
                const response = await fetch(`/students/data?${params}`, {
                    signal: studentController.signal
                });

                if (!response.ok) {
                    throw new Error(`HTTP error: ${response.status}`);
                }

                const data = await response.json();

                document.querySelector("#student-table-body").innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === "AbortError") {
                    return;
                }

                document.querySelector("#student-table-body").innerHTML = `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-red-600">Failed to load students. Please try again.</td>
                    </tr>
                `;
            }
        }

        function renderStudents(data) {
            let studentTableRows = '';

            if (data.students.length === 0) {
                studentTableRows = `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td>
                    </tr>
                `;

                return studentTableRows;
            }

            data.students.forEach(student => {
                studentTableRows += `
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 whitespace-nowrap text-gray-700">${student.id}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">${student.name}</td>
                        <td class="px-4 py-3 text-gray-700">${student.email}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-gray-700">${student.phone}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <a href="/students/${student.id}" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50">View</a>
                                <a href="/students/${student.id}/edit" class="inline-flex items-center rounded-md bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700">Edit</a>
                            </div>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton =
                document.querySelector("#student-previous");

            const nextButton =
                document.querySelector("#student-next");

            const pageLabel =
                document.querySelector("#student-page");

            // Disable Previous on the first page.
            previousButton.disabled = currentStudentPage === 1;

            // Disable Next on the last page.
            nextButton.disabled = currentStudentPage === lastStudentPage;

            // Display the current page.
            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        document.addEventListener("DOMContentLoaded", function () {
            loadStudents(1);
        });

        document
            .querySelector("#student-next")
            .addEventListener("click", function () {
                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }
            });

        document
            .querySelector("#student-previous")
            .addEventListener("click", function () {
                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }
            });

        document
            .querySelector("#student-search")
            .addEventListener("input", function () {
                clearTimeout(studentSearchTimeout);

                studentSearchTimeout = setTimeout(function () {
                    loadStudents(1);
                }, 300);
            });
    </script>
</x-layouts.app>
