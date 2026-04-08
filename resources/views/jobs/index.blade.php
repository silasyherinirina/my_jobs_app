<x-layout>
    <x-slot:heading>
        Job Listings
    </x-slot:heading>

    <div class="space-y-6">

        <form method="GET" action="{{ route('jobs.index') }}" class="mb-6">
            <div class="flex gap-4">

                <input type="text" name="search" placeholder="Search title..." value="{{ request('search') }}"
                    class="border rounded-lg px-4 py-2 w-full">

                <input type="number" name="min_salary" placeholder="Min salary" value="{{ request('min_salary') }}"
                    class="border rounded-lg px-4 py-2 w-40">

                <input type="number" name="max_salary" placeholder="Max salary" value="{{ request('max_salary') }}"
                    class="border rounded-lg px-4 py-2 w-40">

                <select name="category" class="border rounded-lg px-4 py-2">
                    <option value="">All Categories</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->name }}"
                            {{ request('category') == $category->name ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <button class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                    Filter
                </button>

            </div>
        </form>

        @foreach ($jobs as $job)
            <a href="/jobs/{{ $job->id }}"
                class="group block bg-white rounded-xl border border-gray-200 p-6 transition hover:shadow-lg hover:-translate-y-1 duration-200">

                <!-- Employer -->
                <div class="flex items-center gap-3 mb-2">

                    @if ($job->employer->logo)
                        <img src="{{ asset('storage/' . $job->employer->logo) }}" alt="Logo"
                            class="w-10 h-10 rounded-lg object-cover border">
                    @else
                        <div
                            class="w-10 h-10 rounded-lg bg-gray-200 flex items-center justify-center text-xs text-gray-500">
                            N/A
                        </div>
                    @endif

                    <div class="text-sm text-gray-600 font-medium">
                        {{ $job->employer->name }}
                    </div>

                </div>

                <!-- Title -->
                <div class="text-xl font-semibold text-gray-900 group-hover:text-indigo-600 transition">
                    {{ $job->title }}
                </div>

                <div class="text-xs text-gray-500 mt-1">
                    📍 {{ trim(str_ireplace('remote', '', $job->location)) }}
                </div>

                @if (str_contains(strtolower($job->location), 'remote'))
                    <span class="text-xs  text-green-700 px-3 py-1 rounded-full">
                        Remote
                    </span>
                @endif

                <!-- Salary -->
                <div class="mt-3 flex justify-between items-center">

                    <span
                        class="text-xs px-3 py-1 rounded-full
                            @if ($job->status == 'open') bg-indigo-50 text-green-700
                            @elseif($job->status == 'closed') bg-indigo-50 text-red-700
                            @else bg-indigo-50 text-gray-600 @endif">
                        {{ ucfirst($job->status) }}
                    </span>

                    <div class="mt-2 flex gap-2">

                        <span class="text-sm  text-gray-400">
                            {{ $job->category->name ?? 'No Category' }}
                        </span>

                    </div>

                    <span class="text-sm text-gray-400">
                        {{ $job->created_at->diffForHumans() }}
                    </span>

                    @if ($job->expires_at)
                        <span class="text-xs text-gray-400">
                            Expires {{ $job->expires_at->diffForHumans() }}
                        </span>
                    @endif

                    <span class="text-sm font-medium text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full">
                        Pays ${{ number_format($job->salary) }} / year
                    </span>



                </div>



            </a>
        @endforeach

        <!-- Pagination -->
        <div class="mt-10">
            {{ $jobs->links() }}
        </div>

    </div>

</x-layout>
