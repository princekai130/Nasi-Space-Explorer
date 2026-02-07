<x-app-layout>
<h1>Explore Planets</h1>

@foreach($planets as $p)
  <div>
    <h2>{{ $p->name }}</h2>
    <img src="{{ $p->image }}" width="200">
    <br>
    <a href="/planets/{{ $p->id }}">View Detail</a>
  </div>
@endforeach
</x-app-layout>