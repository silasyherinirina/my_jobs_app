<x-layout>
    <x-slot:heading>
        My Candidates
    </x-slot:heading>

    <div class="space-y-6">

        @forelse($applications as $application)
            <div class="bg-white border rounded-xl p-6 shadow-sm">

                <!-- Job Info -->
                <div class="flex justify-between items-center">

                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">
                            {{ $application->job->title }}
                        </h2>

                        <p class="text-sm text-gray-500">
                            {{ $application->job->employer->name }}
                            • 📍 {{ $application->job->location }}
                        </p>
                    </div>



                </div>

                <!-- Actions -->
                <div class="mt-4 flex justify-between items-center">

                    <a href="/jobs/{{ $application->job->id }}" class="text-indigo-600 text-sm hover:underline">
                        View Job
                    </a>

                    <a href="{{ asset('storage/' . $application->cv) }}" target="_blank"
                        class="text-gray-600 text-sm hover:underline">
                        View CV
                    </a>

                    <!-- DELETE BUTTON -->
                    <form action="{{ route('applications.destroy', $application->id) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this application?');">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="text-red-600 text-sm hover:underline">
                            Delete
                        </button>
                    </form>

                </div>

                <!-- Date -->
                <div class="mt-2 text-xs text-gray-400">
                    Applied {{ $application->created_at->diffForHumans() }}
                </div>

            </div>

        @empty

            <div class="text-center text-gray-500">
                You have not applied to any jobs yet.
            </div>
        @endforelse

        <!-- Pagination -->
        <div class="mt-6">
            {{ $applications->links() }}
        </div>

    </div>

</x-layout>
