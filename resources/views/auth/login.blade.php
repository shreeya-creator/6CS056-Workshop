<x-layouts.app title="Login">
    <div class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white shadow-sm p-6 md:mt-8">
        <h1 class="mb-4 text-center text-2xl font-bold text-gray-900 md:text-3xl">Login</h1>

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <x-form-input name="email" label="Email" type="email" autocomplete="email" required />

            <x-form-input name="password" label="Password" type="password" autocomplete="current-password" required />

            <button type="submit" class="w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-center font-medium text-white hover:bg-blue-700">Login</button>

            <p class="text-center text-sm text-gray-600">
                New here? <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:underline">Create an account</a>
            </p>
        </form>
    </div>
</x-layouts.app>
