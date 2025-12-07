<!DOCTYPE html>
<html>
<head>
    <title>Update Book</title>
</head>
<body>
<h2>Update Book</h2>

<form action="/update/{{ $book->id }}" method="POST">
    @csrf
    Title: <input type="text" name="title" value="{{ $book->title }}"><br><br>
    Author: <input type="text" name="author" value="{{ $book->author }}"><br><br>
    Published Date: <input type="date" name="published_date" value="{{ $book->published_date }}"><br><br>
    Genre: <input type="text" name="genre" value="{{ $book->genre }}"><br><br>
    <button type="submit">Update</button>
</form>

<br><a href="/">Back</a>
</body>
</html>
