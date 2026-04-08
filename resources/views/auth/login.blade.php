<x-layout>
    <x-slot:heading>
        Log In
    </x-slot:heading>

    <div class="flex items-center justify-center py-12 px-4">

        <div class="w-full max-w-6xl flex bg-white shadow-2xl rounded-2xl overflow-hidden">

            <!-- LEFT SIDE (Image Section) -->
            <div class="hidden lg:flex w-1/2 bg-cover bg-center relative"
                style="background-image: url('https://images.unsplash.com/photo-1521737604893-d14cc237f11d?q=80&w=2070&auto=format&fit=crop');">

                <!-- Overlay -->
                <div class="absolute inset-0 bg-black/60"></div>

                <!-- Content -->
                <div class="relative z-10 flex flex-col justify-center px-12 text-white">
                    <h2 class="text-3xl font-bold mb-4">
                        Welcome Back
                    </h2>
                    <p class="text-base text-gray-200 leading-relaxed">
                        Manage your jobs, track applicants, and grow your team — all in one place.
                    </p>
                </div>
            </div>

            <!-- RIGHT SIDE (Form Section) -->
            <div class="w-full lg:w-1/2 flex items-center justify-center bg-gray-50 p-10">

                <div class="w-full max-w-md">

                    <!-- Header -->
                    <div class="mb-6 text-center">
                        <h2 class="text-2xl font-bold text-gray-900">
                            Sign in to your account
                        </h2>
                        <p class="mt-2 text-sm text-gray-500">
                            Enter your details below
                        </p>
                    </div>

                    <form method="POST" action="/login" class="space-y-5">
                        @csrf

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">
                                Email Address
                            </label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                                class="mt-2 w-full rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm transition">
                            <x-form-error name="email" />
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">
                                Password
                            </label>

                            <div class="relative mt-2">
                                <input id="password" name="password" type="password" required
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm pr-10 transition">

                                <button type="button" onclick="togglePassword()"
                                    class="absolute inset-y-0 right-0 px-3 text-gray-500 hover:text-gray-700">
                                    👁
                                </button>
                            </div>

                            <x-form-error name="password" />
                        </div>

                        <!-- Remember + Forgot -->
                        <div class="flex items-center justify-between text-sm">
                            <label class="flex items-center gap-2 text-gray-600">
                                <input type="checkbox" name="remember"
                                    class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                Remember me
                            </label>

                            <a href="/forgot-password" class="text-indigo-600 hover:text-indigo-800 font-medium">
                                Forgot password?
                            </a>
                        </div>

                        <!-- Submit -->
                        <button type="submit"
                            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg shadow-md transition duration-200">
                            Sign In
                        </button>
                    </form>

                    <!-- Divider -->
                    <div class="my-6 flex items-center">
                        <div class="flex-grow border-t border-gray-200"></div>
                        <span class="px-4 text-sm text-gray-400">OR</span>
                        <div class="flex-grow border-t border-gray-200"></div>
                    </div>

                    <!-- Social Buttons -->
                    <div class="space-y-3">
                        <button
                            class="w-full flex items-center justify-center gap-3 border border-gray-300 py-2.5 rounded-lg hover:bg-gray-100 transition">
                            <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5 h-5">
                            Continue with Google
                        </button>

                        <button
                            class="w-full flex items-center justify-center gap-3 border border-gray-300 py-2.5 rounded-lg hover:bg-gray-100 transition">
                            <img src="https://www.svgrepo.com/show/448234/github.svg" class="w-5 h-5">
                            Continue with GitHub
                        </button>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Password Toggle -->
    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>

</x-layout>
