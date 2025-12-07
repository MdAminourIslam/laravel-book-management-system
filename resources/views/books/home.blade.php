<!DOCTYPE html>
<html>
<head>
    <title>Book List</title>
</head>
<body>
<h2>Book List</h2>

<a href="/add">Add Book</a> | 
<a href="/search">Search</a>
<br><br>

<table border="1" cellpadding="5">
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Author</th>
    <th>Published Date</th>
    <th>Genre</th>
    <th>Action</th>
</tr>
@foreach($books as $book)
<tr>
    <td>{{ $book->id }}</td>
    <td>{{ $book->title }}</td>
    <td>{{ $book->author }}</td>
    <td>{{ $book->published_date }}</td>
    <td>{{ $book->genre }}</td>
    <td>
        <a href="/update/{{ $book->id }}">Edit</a> |
        <a href="/delete/{{ $book->id }}" onclick="return confirm('Delete this book?')">Delete</a>
    </td>
</tr>
@endforeach
</table>
</body>
</html>
