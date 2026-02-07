<x-app-layout>
<h1>Explore Planets (Public API)</h1>

@foreach($planets as $p)
    <div style="margin-bottom:20px;">
        <h2>{{ $p['englishName'] }}</h2>

        <p>Gravity: {{ $p['gravity'] }} m/s²</p>
        <p>Radius: {{ $p['meanRadius'] }} km</p>

        <a href="/planets/{{ $p['id'] }}">View Detail</a>
    </div>
@endforeach
</x-app-layout>