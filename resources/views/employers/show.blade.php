<x-layout>
    <x-slot:heading>
        Employer Details
    </x-slot:heading>

    <div class="max-w-3xl mx-auto bg-white shadow-md rounded-2xl border border-gray-200 p-8">

        <!-- Header -->
        <div class="flex justify-between items-start">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    {{ $employer->name }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Employer Information
                </p>
            </div>

            @can('update', $employer)
                <div class="flex gap-3">
                    <a href="{{ route('employers.edit', $employer) }}"
                        class="text-indigo-600 hover:underline text-sm font-medium">
                        Edit
                    </a>

                    <form method="POST" action="{{ route('employers.destroy', $employer) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline text-sm font-medium">
                            Delete
                        </button>
                    </form>
                </div>
            @endcan
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-200 my-6"></div>

        <!-- Employer Details -->
        <div class="space-y-4">

            <div>
                <span class="block text-sm font-medium text-gray-500">Email</span>
                <span class="text-gray-900">{{ $employer->email }}</span>
            </div>

            <div>
                <span class="block text-sm font-medium text-gray-500">Phone</span>
                <span class="text-gray-900">
                    {{ $employer->phone ?? 'Not provided' }}
                </span>
            </div>

            <div>
                <span class="block text-sm font-medium text-gray-500">Owner</span>
                <span class="text-gray-900">
                    {{ $employer->user->name ?? 'N/A' }}
                </span>
            </div>

            @if ($employer->logo)
                <img src="{{ asset('storage/' . $employer->logo) }}" alt="Company Logo"
                    class="h-20 w-20 object-contain rounded">
            @else
                <div class="h-20 w-20 bg-gray-200 flex items-center justify-center rounded">
                    <span class="text-gray-500 text-sm">No Logo</span>
                </div>
            @endif

            @if ($employer->description)
                <div class="mt-6">
                    <h3 class="text-lg font-semibold text-gray-900">About the Company</h3>
                    <p class="mt-2 text-gray-600 leading-relaxed">
                        {!! nl2br(e($employer->description)) !!}
                    </p>
                </div>
            @endif

        </div>

        <!-- Jobs Section -->
        @if ($employer->jobs->count())
            <div class="border-t border-gray-200 my-6"></div>

            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                Posted Jobs
            </h3>

            <div class="space-y-3">
                @foreach ($employer->jobs as $job)
                    <div class="p-4 bg-gray-50 rounded-lg flex justify-between items-center">
                        <div>
                            <div class="font-medium text-gray-900">
                                {{ $job->title }}
                            </div>
                            <div class="text-sm text-gray-500">
                                ${{ number_format($job->salary) }}
                            </div>
                        </div>

                        <a href="{{ route('jobs.show', $job) }}" class="text-indigo-600 hover:underline text-sm">
                            View
                        </a>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Back Button -->
        <div class="mt-8">
            <a href="{{ route('employers.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">
                ← Back to Employers
            </a>
        </div>

    </div>
</x-layout>
