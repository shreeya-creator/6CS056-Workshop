<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">Courses</h1>
            <p class="text-gray-600">Browse, search and manage your courses.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="rounded-md bg-blue-600 px-4 py-2 text-center font-medium text-white hover:bg-blue-700">Create Course</a>
    </div>

    <div class="mb-4">
        <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..." autocomplete="off"
               class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 md:max-w-md">
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full min-w-[760px] text-left whitespace-nowrap">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-3 font-medium">ID</th>
                    <th class="px-4 py-3 font-medium">Name</th>
                    @if(auth()->user()->role === 'admin')
                        <th class="px-4 py-3 font-medium">Owner</th>
                    @endif
                    <th class="px-4 py-3 font-medium">Duration</th>
                    <th class="px-4 py-3 font-medium">Fee</th>
                    <th class="px-4 py-3 font-medium">Difficulty</th>
                    <th class="px-4 py-3 font-medium">Active</th>
                    <th class="px-4 py-3 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody id="course-results">
                @forelse($courses as $course)
                    <tr class="border-t border-gray-200 hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $course->id }}</td>
                        <td class="px-4 py-3">{{ $course->name }}</td>
                        @if(auth()->user()->role === 'admin')
                            <td class="px-4 py-3">{{ $course->user->name }}</td>
                        @endif
                        <td class="px-4 py-3">{{ $course->duration }} {{ Str::plural('week', $course->duration) }}</td>
                        <td class="px-4 py-3">Rs. {{ number_format($course->fee, 2) }}</td>
                        <td class="px-4 py-3">{{ $course->difficulty }}</td>
                        <td class="px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2">
                                <a href="{{ route('courses.show', $course) }}" class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">View</a>
                                <a href="{{ route('courses.edit', $course) }}" class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">Edit</a>
                                <x-delete-form :action="route('courses.destroy', $course)" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-6 text-gray-500">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        const isAdmin = @json(auth()->user()->role === 'admin');
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let courseController = null;

        async function searchCourses(search) {
            // Cancel the previous request so an old response can't replace newer results.
            courseController?.abort();
            courseController = new AbortController();

            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`/courses/search?${params}`, {
                    headers: { Accept: 'application/json' },
                    signal: courseController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const courses = await response.json();

                courseResults.innerHTML = courses.length
                    ? courses.map(buildTableRow).join('')
                    : '<tr><td colspan="8" class="px-4 py-6 text-gray-500">No courses found.</td></tr>';
            } catch (error) {
                // A cancelled request is expected, not an error.
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);
                courseResults.innerHTML =
                    '<tr><td colspan="8" class="px-4 py-6 text-red-600">Could not load courses. Please try again.</td></tr>';
            }
        }

        // Debounce: only search once the user has stopped typing for 300ms.
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => searchCourses(this.value.trim()), 300);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const fee = Number(course.fee).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });

            return `
                <tr class="border-t border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3">${course.id}</td>
                    <td class="px-4 py-3">${escapeHtml(course.name)}</td>
                    ${isAdmin ? `<td class="px-4 py-3">${escapeHtml(course.user.name)}</td>` : ''}
                    <td class="px-4 py-3">${course.duration} ${course.duration === 1 ? 'week' : 'weeks'}</td>
                    <td class="px-4 py-3">Rs. ${fee}</td>
                    <td class="px-4 py-3">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <a href="/courses/${course.id}" class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">View</a>
                            <a href="/courses/${course.id}/edit" class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">Edit</a>
                            <form action="/courses/${course.id}" method="POST" class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="cursor-pointer rounded-md border border-red-600 bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>
