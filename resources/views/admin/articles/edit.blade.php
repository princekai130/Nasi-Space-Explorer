<x-app-layout>
<h1>Edit Article</h1>

<form action="/admin/articles/{{ $article->id }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="title" value="{{ $article->title }}"><br><br>

<textarea name="content">{{ $article->content }}</textarea><br><br>

<input type="text" name="image" value="{{ $article->image }}"><br><br>

<button type="submit">Update</button>
</form>
</x-app-layout>