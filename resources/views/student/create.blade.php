<x-layouts.app title="Create Student">
    <div class="mx-auto max-w-2xl">
        <h1 class="mb-4 text-2xl font-bold text-gray-900 md:text-3xl">Create Student</h1>

        <form action="{{ route('students.store') }}" method="POST" class="space-y-4 rounded-lg border border-gray-200 bg-white shadow-sm p-4 md:p-6">
            @csrf

            <x-students.form :student="new \App\Models\Student()" />

            <div class="flex flex-col gap-3 sm:flex-row">
                <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-center font-medium text-white hover:bg-blue-700">Create Student</button>
                <a href="{{ route('students.index') }}" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-center font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>
