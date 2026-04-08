<x-layout>
    <x-slot:heading>
        Employer Dashboard
    </x-slot:heading>

    <!-- Stats -->
    <div class="grid grid-cols-3 gap-6 mb-8">

        <div class="bg-white p-6 rounded-xl shadow">
            <p class="text-gray-500 text-sm">Total Jobs</p>
            <p class="text-2xl font-bold">{{ $totalJobs }}</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow">
            <p class="text-gray-500 text-sm"> Candidat </p>
            <p class="text-2xl font-bold">{{ $totalApplications }}</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow">
            <p class="text-gray-500 text-sm">Latest Activity</p>
            <p class="text-sm text-gray-600">
                {{ now()->diffForHumans() }}
            </p>
        </div>

    </div>

    <!-- Recent Applications -->
    <div class="bg-white p-6 rounded-xl shadow mb-8">
        <h3 class="font-semibold mb-4">Recent  Candidat </h3>

        @forelse($recentApplications as $app)
            <div class="flex justify-between border-b py-3">

                <div>

                    <p class="text-sm text-gray-500">
                        applied to {{ $app->job->title }}
                    </p>
                </div>

                <span class="text-xs text-gray-400">
                    {{ $app->created_at->diffForHumans() }}
                </span>

            </div>
        @empty
            <p class="text-gray-500">No  candidat  yet</p>
        @endforelse
    </div>

    <!-- Jobs List -->
    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="font-semibold mb-4">Your Jobs</h3>

        @foreach ($jobs as $job)
            <div class="flex justify-between border-b py-3">

                <div>
                    <p class="font-medium">{{ $job->title }}</p>
                    <p class="text-sm text-gray-500">
                        {{ $job->applications->count() }} Candidates
                    </p>
                </div>

                <a href="/jobs/{{ $job->id }}" class="text-indigo-600 text-sm">
                    View
                </a>

                @if ((int) $job->applications->count() > 0)
                    <a href="{{ route('applications.index') }}" class="text-indigo-600 text-sm">
                        View Candidates
                    </a>
                @endif

            </div>
        @endforeach
    </div>

</x-layout>
