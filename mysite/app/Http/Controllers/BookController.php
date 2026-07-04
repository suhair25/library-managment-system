<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search', '');
        $genre = $request->input('genre', '');
        $perPage = config('library.items_per_page', 10);

        $books = Book::query()
            ->search($search)
            ->genre($genre)
            ->orderBy('title')
            ->paginate($perPage)
            ->withQueryString();

        return view('books.index', [
            'books' => $books,
            'genres' => Book::getGenresList(),
            'search' => $search,
            'genre' => $genre,
            'canEdit' => Auth::user()->hasRole(['admin', 'librarian']),
        ]);
    }

    public function create(): View
    {
        return view('books.form', [
            'book' => null,
            'genres' => Book::getGenresList(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'isbn' => ['required', 'string', 'max:20'],
            'title' => ['required', 'string', 'max:200'],
            'author' => ['required', 'string', 'max:100'],
            'genre' => ['required', 'string', 'max:50'],
            'publisher' => ['nullable', 'string', 'max:100'],
            'publication_year' => ['nullable', 'integer', 'min:1000', 'max:2099'],
            'total_copies' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
        ]);

        if (Book::where('isbn', $data['isbn'])->exists()) {
            return redirect()->route('book.create')->with('error', 'ISBN already exists.');
        }

        $totalCopies = (int) $data['total_copies'];
        Book::create([
            ...$data,
            'total_copies' => $totalCopies,
            'available_copies' => $totalCopies,
        ]);

        return redirect()->route('book.index')->with('success', 'Book added successfully.');
    }

    public function edit(Book $book): View
    {
        return view('books.form', [
            'book' => $book,
            'genres' => Book::getGenresList(),
        ]);
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $data = $request->validate([
            'isbn' => ['required', 'string', 'max:20'],
            'title' => ['required', 'string', 'max:200'],
            'author' => ['required', 'string', 'max:100'],
            'genre' => ['required', 'string', 'max:50'],
            'publisher' => ['nullable', 'string', 'max:100'],
            'publication_year' => ['nullable', 'integer', 'min:1000', 'max:2099'],
            'total_copies' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
        ]);

        if (Book::where('isbn', $data['isbn'])->where('id', '!=', $book->id)->exists()) {
            return redirect()->route('book.edit', $book)->with('error', 'ISBN already exists.');
        }

        $book->updateWithCopies($data);

        return redirect()->route('book.index')->with('success', 'Book updated successfully.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        $result = $book->deleteIfAllowed();

        return redirect()->route('book.index')->with(
            $result['success'] ? 'success' : 'error',
            $result['message']
        );
    }
}
