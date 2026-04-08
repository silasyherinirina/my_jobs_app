<x-layout>
    <x-slot:heading>{{ isset($employer) ? 'Edit Employer' : 'Create Employer' }}</x-slot:heading>

    <div class="max-w-2xl mx-auto bg-white shadow-md rounded-2xl border p-8">
        <form method="POST"
            action="{{ isset($employer) ? route('employers.update', $employer) : route('employers.store') }}"
            enctype="multipart/form-data">
            @csrf
            @if (isset($employer))
                @method('PATCH')
            @endif

            <x-form-field>
                <x-form-label for="name">Name</x-form-label>
                <x-form-input name="name" id="name" :value="old('name', $employer->name ?? '')" />
                <x-form-error name="name" />
            </x-form-field>

            <x-form-field>
                <x-form-label for="email">Email</x-form-label>
                <x-form-input name="email" id="email" type="email" :value="old('email', $employer->email ?? '')" />
                <x-form-error name="email" />
            </x-form-field>

            <x-form-field>
                <x-form-label for="phone">Phone</x-form-label>
                <x-form-input name="phone" id="phone" :value="old('phone', $employer->phone ?? '')" />
                <x-form-error name="phone" />
            </x-form-field>

            <x-form-field>
                <x-form-label for="logo">Company Logo</x-form-label>
                <div class="mt-2">
                    <input type="file" name="logo" id="logo" accept="image/*"
                        class="border rounded-lg px-4 py-2 w-full">
                    <x-form-error name="logo" />
                </div>

                <textarea name="description" id="description" rows="4" class="border rounded-lg px-4 py-2 w-full">{{ old('description', $employer->description) }}</textarea>
            </x-form-field>



            <div class="mt-6 flex justify-end gap-4">
                <a href="{{ route('employers.index') }}" class="text-gray-600 hover:text-gray-900">Cancel</a>
                <x-form-button>{{ isset($employer) ? 'Update Employer' : 'Create Employer' }}</x-form-button>
            </div>
        </form>
    </div>
</x-layout>
