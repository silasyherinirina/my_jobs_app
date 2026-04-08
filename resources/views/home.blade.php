<x-layout>
    <x-slot:heading>

    </x-slot:heading>

    <div class="relative h-[70vh] rounded-xl overflow-hidden shadow-lg">

        <!-- Background Image -->
        <div class="absolute inset-0 bg-cover bg-center"
            style="background-image: url('https://images.unsplash.com/photo-1492724441997-5dc865305da7?q=80&w=2070&auto=format&fit=crop');"
            </div>

            <!-- Dark Overlay -->
            <div class="absolute inset-0 bg-black/50"></div>

            <!-- Content -->
            <div class="relative z-10 flex items-center justify-center h-full">
                <div class="text-center text-white">
                    <h2 class="text-2xl font-bold mb-4">
                        Welcome to Gasy Offer
                    </h2>
                    <p class="text-lg mb-6">
                        Find your dream job today.
                    </p>
                    <a href="/jobs" class="bg-indigo-600 hover:bg-indigo-700 px-6 py-3 rounded-lg font-medium shadow">
                        Browse Jobs
                    </a>
                </div>
            </div>

        </div>

</x-layout>
