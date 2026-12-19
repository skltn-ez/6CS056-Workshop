<x-layouts.app title="Login">
    <div class="flex flex-1 items-center justify-center py-4 md:py-10">
        <div class="w-full max-w-md mx-auto rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="mb-6 text-center text-2xl font-bold text-gray-900">Login</h1>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <x-form-input
                    name="email"
                    label="Email"
                    type="email"
                    required
                />

                <x-form-input
                    name="password"
                    label="Password"
                    type="password"
                    required
                />

                <div class="mb-6">
                    <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                        <input type="checkbox" name="remember" value="1" class="h-4 w-4 accent-blue-600">
                        Remember me
                    </label>
                </div>

                <button type="submit" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Login</button>
            </form>

            <p class="mt-6 text-center text-sm text-gray-600">Don't have an account? <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-700 hover:underline">Register</a></p>
        </div>
    </div>
</x-layouts.app>
