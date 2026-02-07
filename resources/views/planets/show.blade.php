<h1>{{ $apiPlanet['name'] }}</h1>

<p>Gravity: {{ $apiPlanet['gravity'] }}</p>

@if($localPlanet)
    <hr>
    <h3>About This Planet</h3>
    <p>{{ $localPlanet->description }}</p>
@endif
