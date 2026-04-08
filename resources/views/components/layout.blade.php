<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-100">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    @stack('styles')
</head>

<body class="h-full overflow-hidden">

    <!-- 🔥 FIXED NAVBAR -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-gray-900 h-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 h-full">
            <div class="flex h-full items-center justify-between">

                <!-- Left Side -->
                <div class="flex items-center space-x-6">
                    <a href="/" class="text-white font-bold text-lg">
                        Gasy Offer App
                    </a>

                    <div class="flex space-x-4">
                        <x-nav-link href="/" :active="request()->is('/')">Home</x-nav-link>
                        <x-nav-link href="/jobs" :active="request()->is('jobs')">Jobs</x-nav-link>
                        <x-nav-link href="/contact" :active="request()->is('contact')">Contact</x-nav-link>
                    </div>
                </div>

                <!-- Right Side -->
                <div class="flex items-center space-x-4">
                    @guest
                        <x-nav-link href="/login" :active="request()->is('login')">Log In</x-nav-link>
                        <x-nav-link href="/register" :active="request()->is('register')">Register</x-nav-link>
                    @endguest

                    @auth

                        <a href="{{ route('employers.index') }}"
                            class="text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
                            Employer
                        </a>



                        <a href="{{ route('employer.dashboard') }}"
                            class="text-gray-300 hover:bg-gray-700 px-3 py-2 rounded-md text-sm">
                            Dashboard
                        </a>

                        <form method="POST" action="/logout">
                            @csrf
                            <button type="submit"
                                class="text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
                                Log Out
                            </button>
                        </form>

                        <div class="relative">

                            <!-- Bell -->
                            <button class="relative text-gray-300 hover:text-white">
                                🔔

                                <!-- Badge -->
                                @if (auth()->user()->unreadNotifications->count() > 0)
                                    <span
                                        class="absolute -top-2 -right-2 bg-red-600 text-white text-xs px-2 py-0.5 rounded-full">
                                        {{ auth()->user()->unreadNotifications->count() }}
                                    </span>
                                @endif
                            </button>
                            <div class="absolute right-0 mt-2 w-72 bg-white rounded-xl shadow-lg">

                                @forelse(auth()->user()->unreadNotifications as $notification)
                                    <a href="/notifications/{{ $notification->id }}/read"
                                        class="block px-4 py-3 border-b hover:bg-gray-50">

                                        <p class="text-sm font-semibold text-gray-800">
                                            {{ $notification->data['message'] }}
                                        </p>

                                        <p class="text-xs text-gray-500">
                                            {{ $notification->data['job_title'] }}
                                        </p>

                                        <p class="text-xs text-gray-400 mt-1">
                                            {{ $notification->created_at->diffForHumans() }}
                                        </p>

                                    </a>

                                @empty

                                    <p class="p-4 text-sm text-gray-500">
                                        No new notifications
                                    </p>
                                @endforelse

                            </div>

                        </div>

                    @endauth
                </div>

            </div>
        </div>
    </nav>


    <!-- 🔥 FIXED HEADER -->
    <header class="fixed top-16 left-0 right-0 z-40 bg-white shadow h-20">
        <div class="mx-auto max-w-7xl px-4 h-full flex justify-between items-center">
            <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                {{ $heading }}
            </h1>

            @if (request()->is('jobs'))
                <a href="/jobs/create"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium shadow">
                    Create Job
                </a>
            @endif
        </div>
    </header>


    <!-- 🔥 SCROLLABLE CONTENT ONLY -->
    <main class="absolute top-36 bottom-0 left-0 right-0 overflow-y-auto">
        <div class="mx-auto max-w-7xl py-6 px-4 sm:px-6 lg:px-8">
            {{ $slot }}
        </div>
    </main>

    @stack('scripts')
</body>

</html>
