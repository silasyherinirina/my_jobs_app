<x-layout>
    <x-slot:heading>
        Create Job
    </x-slot:heading>

    <div class="max-w-2xl mx-auto bg-white shadow-md rounded-2xl border border-gray-200 p-8">

        <form method="POST" action="/jobs">
            @csrf

            <!-- Header -->
            <div class="mb-8">
                <h2 class="text-xl font-bold text-gray-900">Create a New Job</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Fill in the details below to publish a new job listing.
                </p>
            </div>

            <!-- Form Fields -->
            <div class="space-y-6">

                <!-- Title -->
                <x-form-field>
                    <x-form-label for="title">Job Title</x-form-label>
                    <div class="mt-2">
                        <x-form-input name="title" id="title" placeholder="e.g. Senior Developer"
                            :value="old('title')" />

                        <x-form-error name="title" />
                    </div>
                </x-form-field>

                <!-- Salary -->
                <x-form-field>
                    <x-form-label for="salary">Annual Salary</x-form-label>
                    <div class="mt-2">
                        <x-form-input name="salary" id="salary" placeholder="50000" :value="old('salary')" />

                        <x-form-error name="salary" />
                    </div>
                </x-form-field>

                <!-- Employer -->
                <x-form-field>
                    <x-form-label for="employer_id">Employer</x-form-label>

                    <div class="mt-2">
                        <select name="employer_id" id="employer_id"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                            <option value="">Select Employer</option>

                            @foreach ($employers as $employer)
                                <option value="{{ $employer->id }}"
                                    {{ old('employer_id') == $employer->id ? 'selected' : '' }}>
                                    {{ $employer->name }}
                                </option>
                            @endforeach

                        </select>

                        <x-form-error name="employer_id" />
                    </div>
                </x-form-field>

                <x-form-field>
                    <x-form-label for="status">Job Status</x-form-label>

                    <div class="mt-2">
                        <select name="status" id="status"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                            <option value="open" {{ old('status') == 'open' ? 'selected' : '' }}>
                                Open
                            </option>

                            <option value="closed" {{ old('status') == 'closed' ? 'selected' : '' }}>
                                Closed
                            </option>

                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>
                                Draft
                            </option>

                        </select>

                        <x-form-error name="status" />
                    </div>
                </x-form-field>

                <x-form-field>
                    <x-form-label for="location">Job Location</x-form-label>

                    <div class="mt-2">
                        <x-form-input name="location" id="location" placeholder="e.g. Remote, Paris, New York"
                            :value="old('location')" />

                        <x-form-error name="location" />
                    </div>
                </x-form-field>

                <x-form-field>
                    <x-form-label for="category_id">Category</x-form-label>

                    <div class="mt-2">
                        <select name="category_id" class="w-full rounded-lg border-gray-300">

                            <option value="">Select Category</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>

                        <x-form-error name="category_id" />
                    </div>
                </x-form-field>

                <x-form-field>
                    <x-form-label for="duration">Job Duration (days)</x-form-label>

                    <div class="mt-2">
                        <x-form-input type="number" name="duration" id="duration" placeholder="e.g. 30"
                            :value="old('duration')" />

                        <x-form-error name="duration" />
                    </div>
                </x-form-field>

            </div>

            <!-- Buttons -->
            <div class="mt-10 flex items-center justify-end gap-x-4">

                <a href="/jobs" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition">
                    Cancel
                </a>

                <x-form-button>
                    Publish Job
                </x-form-button>

            </div>

        </form>

    </div>
</x-layout>
