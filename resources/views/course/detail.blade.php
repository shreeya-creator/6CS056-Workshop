<x-layouts.app title="Course Details">
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-4 text-2xl font-bold text-gray-900 md:text-3xl">Course Details</h1>

        <dl class="grid grid-cols-1 gap-4 rounded-lg border border-gray-200 bg-white shadow-sm p-4 wrap-anywhere md:grid-cols-2 md:p-6">
            <div>
                <dt class="text-sm text-gray-500">ID</dt>
                <dd class="font-medium">{{ $course->id }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Name</dt>
                <dd class="font-medium">{{ $course->name }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="text-sm text-gray-500">Description</dt>
                <dd class="font-medium whitespace-pre-line">{{ $course->description }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Duration</dt>
                <dd class="font-medium">{{ $course->duration . ' ' . Str::plural('week', $course->duration) }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Fee</dt>
                <dd class="font-medium">{{ 'Rs. ' . number_format($course->fee, 2) }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Difficulty</dt>
                <dd class="font-medium">{{ $course->difficulty }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Active</dt>
                <dd class="font-medium">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
            </div>
        </dl>

        <div class="mt-4 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('courses.edit', $course) }}" class="rounded-md bg-blue-600 px-4 py-2 text-center font-medium text-white hover:bg-blue-700">Edit Course</a>
            <a href="{{ route('courses.index') }}" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-center font-medium text-gray-700 hover:bg-gray-50">Back to Courses</a>
        </div>
    </div>
</x-layouts.app>
