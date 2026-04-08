<x-layout>
    <x-slot:heading>Employers</x-slot:heading>

    <a href="{{ route('employers.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg">
        Add Employer
    </a>

    <div class="space-y-4 mt-6">
        @foreach ($employers as $employer)
            <div class="p-4 bg-white rounded shadow flex justify-between items-center">
                <div>
                    <div class="font-bold">{{ $employer->name }}</div>
                    <div class="text-sm text-gray-500">{{ $employer->email }}</div>
                    @if ($employer->phone)
                        <div class="text-sm text-gray-400">{{ $employer->phone }}</div>
                    @endif

                    @if ($employer->logo)
                        <img src="{{ asset('storage/' . $employer->logo) }}" alt="Company Logo"
                            class="h-20 w-20 object-contain rounded">
                    @else
                        <div class="h-20 w-20 bg-gray-200 flex items-center justify-center rounded">
                            <span class="text-gray-500 text-sm">No Logo</span>
                        </div>
                    @endif
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('employers.show', $employer) }}" class="text-indigo-600 hover:underline">Show</a>
                    <a href="{{ route('employers.edit', $employer) }}" class="text-indigo-600 hover:underline">Edit</a>
                    <form method="POST" action="{{ route('employers.destroy', $employer) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline"
                            onclick="return confirm('Are you sure you want to delete this job?')">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $employers->links() }}
    </div>
</x-layout>
