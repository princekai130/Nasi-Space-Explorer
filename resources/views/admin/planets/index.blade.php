<x-app-layout>

@if(session('success'))
    <div class="p-4 bg-green-500 text-black">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="p-4 bg-red-500 text-white">
        {{ session('error') }}
    </div>
@endif

<form method="POST" action="/admin/planets/fetch">
    @csrf
    <button class="px-6 py-3 bg-cyan-500 text-black font-bold">
        Fetch Planets
    </button>
</form>

<hr class="my-6">

@foreach($planets as $p)
<div class="flex items-center justify-between py-2 border-b">
    <div>
        <strong>{{ $p->english_name }}</strong>
        <span class="text-xs opacity-60">({{ $p->type }})</span>
    </div>

    <form method="POST" action="/admin/planets/{{ $p->id }}/toggle">
        @csrf
        @method('PATCH')
        <button
            class="px-4 py-1 text-xs font-bold rounded
            {{ $p->published ? 'bg-green-500 text-black' : 'bg-gray-400 text-white' }}">
            {{ $p->published ? 'Published' : 'Draft' }}
        </button>
    </form>
</div>
@endforeach


</x-app-layout>
