<x-app-layout>

<h1>{{ $planet['englishName'] }}</h1>

<p><b>Gravity:</b> {{ $planet['gravity'] }} m/s²</p>
<p><b>Mean Radius:</b> {{ $planet['meanRadius'] }} km</p>
<p><b>Density:</b> {{ $planet['density'] ?? 'N/A' }}</p>
<p><b>Escape Velocity:</b> {{ $planet['escape'] ?? 'N/A' }} m/s</p>

@if(isset($planet['moons']))
    <p><b>Moons:</b></p>
    <ul>
        @foreach($planet['moons'] as $moon)
            <li>{{ $moon['moon'] }}</li>
        @endforeach
    </ul>
@else
    <p>No moons</p>
@endif

<a href="/planets">Back</a>


</x-app-layout>