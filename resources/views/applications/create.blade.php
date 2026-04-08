<x-layout>
    <x-slot:heading>
        Apply for {{ $job->title ?? 'Job' }}
    </x-slot:heading>

    <div class="max-w-2xl mx-auto bg-white shadow-lg rounded-2xl border border-gray-100 p-8 mt-6">

        <!-- Job Header -->
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-1">
                {{ $job->title ?? 'Job Title' }}
            </h2>

            <p class="text-sm text-gray-500">
                {{ $job->employer?->name ?? 'Confidential Company' }} • 📍
                {{ $job->location ?? 'Location not specified' }}
            </p>
        </div>

        <!-- Application Form -->
        <form method="POST" action="{{ route('applications.store', $job) }}" enctype="multipart/form-data">
            @csrf

            <!-- CV Upload -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700">Upload CV (PDF)</label>
                <input type="file" name="cv" class="mt-2 border rounded-lg px-4 py-2 w-full"
                    accept="application/pdf">
                <x-form-error name="cv" />
            </div>

            <!-- Cover Letter -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700">Cover Letter</label>
                <textarea name="cover_letter" rows="6" class="mt-2 border rounded-lg px-4 py-2 w-full"
                    placeholder="Write a short message to the employer...">{{ old('cover_letter') }}</textarea>
                <x-form-error name="cover_letter" />
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-between items-center mt-6">
                <a href="{{ route('jobs.show', $job) }}" class="text-gray-600 hover:text-gray-900 text-sm">
                    ← Cancel
                </a>

                <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-medium transition">
                    Submit Application
                </button>
            </div>

        </form>
    </div>
</x-layout>
