<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
</head>
<body>
<h2>Add Book</h2>

<form action="/add" method="POST">
    @csrf
    Title: <input type="text" name="title"><br><br>
    Author: <input type="text" name="author"><br><br>
    Published Date: <input type="date" name="published_date"><br><br>
    Genre: <input type="text" name="genre"><br><br>
    <button type="submit">Save</button>
</form>

<br><a href="/">Back</a>
</body>
</html>
