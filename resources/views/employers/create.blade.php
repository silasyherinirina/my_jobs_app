<x-layout>
    <x-slot:heading>
        Create Employer
    </x-slot:heading>

    <div class="max-w-2xl mx-auto bg-white shadow-md rounded-2xl border border-gray-200 p-8">

        <form method="POST" action="{{ route('employers.store') }}" enctype="multipart/form-data">
            @csrf

            <!-- Header -->
            <div class="mb-8">
                <h2 class="text-xl font-bold text-gray-900">Create a New Employer</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Add employer contact details below.
                </p>
            </div>

            <!-- Form Fields -->
            <div class="space-y-6">

                <!-- Name -->
                <x-form-field>
                    <x-form-label for="name">Employer Name</x-form-label>
                    <div class="mt-2">
                        <x-form-input name="name" id="name" placeholder="e.g. Tech Solutions Ltd"
                            :value="old('name')" />
                        <x-form-error name="name" />
                    </div>
                </x-form-field>

                <!-- Email -->
                <x-form-field>
                    <x-form-label for="email">Email Address</x-form-label>
                    <div class="mt-2">
                        <x-form-input type="email" name="email" id="email" placeholder="contact@company.com"
                            :value="old('email')" />
                        <x-form-error name="email" />
                    </div>
                </x-form-field>

                <!-- Phone -->
                <x-form-field>
                    <x-form-label for="phone">Phone Number</x-form-label>
                    <div class="mt-2">
                        <x-form-input name="phone" id="phone" placeholder="+1 234 567 890" :value="old('phone')" />
                        <x-form-error name="phone" />
                    </div>
                </x-form-field>

                <x-form-field>
                    <x-form-label for="logo">Company Logo</x-form-label>
                    <div class="mt-2">
                        <input type="file" name="logo" id="logo" accept="image/*"
                            class="border rounded-lg px-4 py-2 w-full">
                        <x-form-error name="logo" />
                    </div>
                </x-form-field>

                <x-form-field>
                    <x-form-label for="description">Company Description</x-form-label>
                    <div class="mt-2">
                        <textarea name="description" id="description" rows="4" class="border rounded-lg px-4 py-2 w-full"
                            placeholder="Describe the company, mission, industry, culture...">{{ old('description') }}</textarea>
                        <x-form-error name="description" />
                    </div>
                </x-form-field>

            </div>

            <!-- Buttons -->
            <div class="mt-10 flex items-center justify-end gap-x-4">

                <a href="{{ route('employers.index') }}"
                    class="text-sm font-medium text-gray-600 hover:text-gray-900 transition">
                    Cancel
                </a>

                <x-form-button>
                    Create Employer
                </x-form-button>

            </div>

        </form>

    </div>
</x-layout>
