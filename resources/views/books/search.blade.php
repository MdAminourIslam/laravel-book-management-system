<!DOCTYPE html>
<html>
<head>
    <title>Search Book</title>
</head>
<body>

<h2>Search Book</h2>

<form action="/search" method="POST">
    @csrf
    <input type="text" name="title" placeholder="Enter book title">
    <button type="submit">Search</button>
</form>

@if(isset($books))
    <h4>Result for "{{ $query }}"</h4>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Published Date</th>
            <th>Genre</th>
        </tr>
        @forelse($books as $b)
            <tr>
                <td>{{ $b->id }}</td>
                <td>{{ $b->title }}</td>
                <td>{{ $b->author }}</td>
                <td>{{ $b->published_date }}</td>
                <td>{{ $b->genre }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No result found</td>
            </tr>
        @endforelse
    </table>
@endif

<br>
<a href="/">Back</a>

</body>
</html>
