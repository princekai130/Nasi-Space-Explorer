<x-app-layout>
<h1>{{ $planet->name }}</h1>

<img src="{{ $planet->image }}" width="400">

<p>{{ $planet->description }}</p>

<a href="/planets">Back</a>
</x-app-layout>