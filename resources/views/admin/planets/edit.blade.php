<x-app-layout>
<h1>Edit Planet</h1>

<form action="/admin/planets/{{ $planet->id }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="name" value="{{ $planet->name }}"><br><br>

<textarea name="description">{{ $planet->description }}</textarea><br><br>

<input type="text" name="image" value="{{ $planet->image }}">

<button type="submit">Update</button>
</form>
</x-app-layout>