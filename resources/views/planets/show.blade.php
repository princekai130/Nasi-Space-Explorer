<x-app-layout>
    <div class="min-h-screen px-8 py-16 max-w-4xl mx-auto">

        <h1 class="text-5xl font-black uppercase italic mb-6">
            {{ $planet->english_name }}
        </h1>

        <p class="text-sm text-gray-400 uppercase tracking-widest mb-10">
            {{ strtoupper($planet->type) }}
        </p>

        <img
            src="{{ $planet->image_url }}"
            alt="{{ $planet->english_name }}"
            class="w-full rounded-3xl mb-12"
            onerror="this.src='https://images.unsplash.com/photo-1446776811953-b23d57bd21aa'"
        >

        <div class="space-y-4 text-sm">
            <p><strong>Gravity:</strong> {{ $planet->gravity }} m/s²</p>
            <p><strong>Radius:</strong> {{ $planet->radius }} km</p>
            <p><strong>Density:</strong> {{ $planet->density }}</p>
            <p><strong>Moons:</strong> {{ $planet->moons }}</p>
        </div>

        @if($apiPlanet)
            <hr class="my-10">

            <h3 class="text-xl font-black uppercase mb-4">
                Data Observasi Tambahan
            </h3>

            <p class="text-sm opacity-70">
                Mean Radius: {{ $apiPlanet['meanRadius'] ?? 'N/A' }} km<br>
                Gravity (API): {{ $apiPlanet['gravity'] ?? 'N/A' }}
            </p>
        @endif

        <div class="mt-12">
            <a href="/planets" class="text-cyan-500 uppercase text-xs tracking-widest">
                ← Kembali
            </a>
        </div>

    </div>
</x-app-layout>