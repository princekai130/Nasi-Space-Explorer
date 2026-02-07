<x-app-layout>
<h1>Add Article</h1>

<form action="/admin/articles" method="POST">
@csrf

<input type="text" name="title" placeholder="Title"><br><br>

<textarea name="content" placeholder="Content"></textarea><br><br>

<input type="text" name="image" placeholder="Image URL"><br><br>

<button type="submit">Save</button>
</form>
</x-app-layout>