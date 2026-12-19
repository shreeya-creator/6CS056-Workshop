<x-layouts.app title="Register">
    <div class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white shadow-sm p-6 md:mt-8">
        <h1 class="mb-4 text-center text-2xl font-bold text-gray-900 md:text-3xl">Register</h1>

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf

            <x-form-input name="name" label="Name" autocomplete="name" required />

            <x-form-input name="email" label="Email" type="email" autocomplete="email" required />

            <x-form-input name="password" label="Password" type="password" autocomplete="new-password" required />

            <x-form-input name="password_confirmation" label="Confirm Password" type="password"
                          autocomplete="new-password" required />

            <button type="submit" class="w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-center font-medium text-white hover:bg-blue-700">Register</button>

            <p class="text-center text-sm text-gray-600">
                <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:underline">Already have an account?</a>
            </p>
        </form>
    </div>
</x-layouts.app>
