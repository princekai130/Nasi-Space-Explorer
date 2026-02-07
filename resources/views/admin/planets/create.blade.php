<x-app-layout>
<h1>Add Planet</h1>

<form action="/admin/planets" method="POST">
@csrf

<input type="text" name="name" placeholder="Planet Name"><br><br>

<textarea name="description" placeholder="Description"></textarea><br><br>

<input type="text" name="image" placeholder="Image URL"><br><br>

<button type="submit">Save</button>
</form>
</x-app-layout>