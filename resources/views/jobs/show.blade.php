<x-layout>
    <x-slot:heading>
        {{ $job->title }}
    </x-slot:heading>

    @if (session('success'))
        <div class="mb-6 flex items-center gap-2 p-4 rounded-lg bg-green-100 text-green-700 border border-green-200">
            <span>✅</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-lg border border-gray-100 p-10">



        <!-- Header -->
        <div class="flex justify-between items-start mb-6">
            <div>
                <p class="text-sm text-gray-500">
                    {{ $job->employer->name }}
                </p>

                <h1 class="text-3xl font-bold text-gray-900 mt-1">
                    {{ $job->title }}
                </h1>
            </div>

            <!-- Status Badge -->
            @if ($job->status === 'open')
                <span class="bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full">
                    Open
                </span>
            @else
                <span class="bg-gray-200 text-gray-600 text-xs font-semibold px-3 py-1 rounded-full">
                    Closed
                </span>
            @endif
        </div>

        <!-- Job Meta -->
        <div class="flex flex-wrap items-center gap-4 mb-8 text-sm text-gray-600">

            <!-- Salary -->
            <div class="bg-indigo-50 text-indigo-600 px-4 py-2 rounded-lg font-medium">
                💰 ${{ number_format($job->salary) }} / year
            </div>

            <!-- Placeholder for future fields -->
            <div class="px-4 py-2 bg-gray-100 rounded-lg">
                📍 Remote / On-site
            </div>

            <div class="px-4 py-2 bg-gray-100 rounded-lg">
                🕒 Full-time
            </div>
        </div>

        <!-- Divider -->
        <hr class="my-6">

        <!-- Description -->
        <div class="prose max-w-none text-gray-700 leading-relaxed">
            <h3>Job Description</h3>

            <p>
                This is an exciting opportunity to join our team as a <strong>{{ $job->title }}</strong>.
                We are looking for motivated professionals ready to grow, collaborate, and make an impact.
            </p>

            <p>
                You will work closely with a dynamic team, contribute to meaningful projects, and help
                drive innovation within the company.
            </p>

            <h3>Responsibilities</h3>
            <ul>
                <li>Collaborate with cross-functional teams</li>
                <li>Deliver high-quality work on time</li>
                <li>Continuously improve processes and systems</li>
            </ul>
        </div>

        <!-- Actions -->
        <div class="mt-10 flex flex-col sm:flex-row justify-between items-center gap-4">

            <!-- Back -->
            <a href="/jobs" class="text-sm text-gray-500 hover:text-indigo-600 transition">
                ← Back to Listings
            </a>

            <!-- Right Actions -->
            <div class="flex items-center gap-3">

                @can('edit', $job)
                    <a href="/jobs/{{ $job->id }}/edit"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2 rounded-lg text-sm font-medium transition">
                        Edit
                    </a>
                @endcan

                @if ($job->status === 'open')
                    <a href="{{ route('applications.create', $job) }}"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-medium shadow transition">
                        Apply Now
                    </a>
                @else
                    <span class="bg-gray-300 text-gray-600 px-6 py-2 rounded-lg text-sm">
                        Applications Closed
                    </span>
                @endif

            </div>
        </div>

    </div>
</x-layout>
