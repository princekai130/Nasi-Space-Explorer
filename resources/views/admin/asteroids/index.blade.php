<x-app-layout>

@if(session('success'))
    <div class="mb-4 text-green-500 font-bold">
        ✅ {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="mb-4 text-red-500 font-bold">
        ❌ {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="/admin/asteroids/fetch">
    @csrf
    <input type="date" name="start_date" value="{{ now()->subDays(3)->toDateString() }}">
    <input type="date" name="end_date" value="{{ now()->toDateString() }}">
    <button type="submit">Fetch Asteroids</button>
</form>

<hr class="my-6">

@foreach($asteroids as $a)
    <p class="text-xs text-[var(--text-muted)] mb-2">
        Maksimal 7 hari per fetch (batas NASA API)
    </p>

    <p>
        {{ $a->close_approach_date }} — 
        {{ $a->name }} —
        {{ $a->is_hazardous ? '⚠️ Hazardous' : '✅ Safe' }}
    </p>
@endforeach

</x-app-layout>
