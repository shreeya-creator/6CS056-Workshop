<x-layouts.app title="Student Details">
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-4 text-2xl font-bold text-gray-900 md:text-3xl">Student Details</h1>

        <dl class="grid grid-cols-1 gap-4 rounded-lg border border-gray-200 bg-white shadow-sm p-4 wrap-anywhere md:grid-cols-2 md:p-6">
            <div>
                <dt class="text-sm text-gray-500">ID</dt>
                <dd class="font-medium">{{ $student->id }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Name</dt>
                <dd class="font-medium">{{ $student->name }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Email</dt>
                <dd class="font-medium">{{ $student->email }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Phone</dt>
                <dd class="font-medium">{{ $student->phone }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="text-sm text-gray-500">Address</dt>
                <dd class="font-medium whitespace-pre-line">{{ $student->address }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Date of Birth</dt>
                <dd class="font-medium">{{ $student->date_of_birth?->format('d M Y') }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Age</dt>
                <dd class="font-medium">{{ $student->age ?? 'Not available' }}</dd>
            </div>
        </dl>

        <div class="mt-4 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('students.edit', $student) }}" class="rounded-md bg-blue-600 px-4 py-2 text-center font-medium text-white hover:bg-blue-700">Edit Student</a>
            <a href="{{ route('students.index') }}" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-center font-medium text-gray-700 hover:bg-gray-50">Back to Students</a>
        </div>
    </div>
</x-layouts.app>
