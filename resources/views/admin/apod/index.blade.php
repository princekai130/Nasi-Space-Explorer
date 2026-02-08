<x-app-layout>

{{-- SUCCESS --}}
@if(session('success'))
    <div class="mb-4 px-6 py-4 bg-green-500/10 border border-green-500 text-green-500 rounded-xl">
        {{ session('success') }}
    </div>
@endif

{{-- ERROR --}}
@if(session('error'))
    <div class="mb-4 px-6 py-4 bg-red-500/10 border border-red-500 text-red-500 rounded-xl">
        {{ session('error') }}
    </div>
@endif

{{-- VALIDATION --}}
@if($errors->any())
    <div class="mb-4 px-6 py-4 bg-red-500/10 border border-red-500 text-red-500 rounded-xl">
        <ul class="list-disc ml-4 text-sm">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="/admin/apod/fetch" class="flex items-center gap-4 mb-8">
    @csrf
    <input type="date" name="date" required
           class="px-4 py-2 rounded-lg bg-[var(--bg-secondary)] border border-[var(--border-color)]">
    <button type="submit"
            class="px-6 py-2 bg-cyan-500 text-black rounded-lg font-bold">
        Fetch APOD
    </button>
</form>

<hr class="border-[var(--border-color)] mb-8">

@if($apods->count() === 0)
    <p class="text-[var(--text-muted)] italic">Belum ada data APOD.</p>
@endif

@foreach($apods as $a)
    <p class="text-sm">
        <strong>{{ $a->date }}</strong> — {{ $a->title }}
    </p>
@endforeach

</x-app-layout>
