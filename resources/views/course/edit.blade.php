<x-layouts.app title="Edit Course">
    <div class="mx-auto max-w-2xl">
        <h1 class="mb-4 text-2xl font-bold text-gray-900 md:text-3xl">Edit Course</h1>

        <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-4 rounded-lg border border-gray-200 bg-white shadow-sm p-4 md:p-6">
            @csrf
            @method('PUT')

            @include('course._form')

            <div class="flex flex-col gap-3 sm:flex-row">
                <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-center font-medium text-white hover:bg-blue-700">Update Course</button>
                <a href="{{ route('courses.show', $course) }}" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-center font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>
