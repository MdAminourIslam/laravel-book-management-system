<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    // Home page: show all books
    public function home()
    {
        $books = Book::all();
        return view('books.home', compact('books'));
    }

    // Show add form
    public function showAddForm()
    {
        return view('books.add');
    }

    // Save new book
    public function addBook(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'published_date' => 'required|date',
            'genre' => 'required',
        ]);

        Book::create($request->all());
        return redirect('/')->with('success', 'Book added successfully!');
    }

    // Show update form
    public function showUpdateForm($id)
    {
        $book = Book::findOrFail($id);
        return view('books.update', compact('book'));
    }

    // Update book info
    public function updateBook(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'published_date' => 'required|date',
            'genre' => 'required',
        ]);

        $book = Book::findOrFail($id);
        $book->update($request->all());
        return redirect('/')->with('success', 'Book updated successfully!');
    }

    // Delete book
    public function deleteBook($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();
        return redirect('/')->with('success', 'Book deleted successfully!');
    }

    // Search form
    public function searchForm()
    {
        return view('books.search');
    }

    // Search book by title
    public function searchBook(Request $request)
    {
        $query = $request->input('title');
        $books = Book::where('title', 'LIKE', "%$query%")->get();
        return view('books.search', compact('books', 'query'));
    }
}
