<?php

namespace App\Http\Controllers\Book;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $title = "Book";

        $booksQuery = Book::with('categories')
            ->whereNull('deleted_at');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $booksQuery->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('authors', 'like', "%{$search}%");
            });
        }

        $books = $booksQuery
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('book.index', compact('title', 'books'));
    }

    public function create()
    {
        $title = "Add New Book";
        $categories = Category::whereNull('deleted_at')->get();
        return view('book.create', compact('title', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'authors' => 'required|string|max:255',
            'isbn' => 'required|string|max:13|unique:books,isbn',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
        ]);

        $book = Book::create($request->only(['title', 'description', 'authors', 'isbn']));

        $book->categories()->attach($request->categories);

        return redirect()->route('book.index')
            ->with('success', 'Book successfully added.');
    }

    public function show($id)
    {
        $title = "Book Detail";
        $book = Book::findOrFail($id);
        return view('book.show', compact('title', 'book'));
    }

    public function edit($id)
    {
        $title = "Edit Book";
        $books = Book::with('categories')->findOrFail($id);
        $categories = Category::all();
        $selectedCategories = $books->categories->pluck('id')->toArray();

        return view('book.edit', compact('title', 'books', 'categories', 'selectedCategories'));
    }

    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'required|string|max:500',
            'authors' => 'required|string|max:100',
            'isbn' => 'required|string|max:13|unique:books,isbn,' . $id,
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
        ]);

        $book->update($request->only(['title', 'description', 'authors', 'isbn']));

        $book->categories()->sync($request->categories);

        return redirect()
            ->route('book.index')
            ->with('success', 'Book successfully updated.');
    }

    public function destroy($id)
    {
        $book = Book::whereNull('deleted_at')->findOrFail($id);

        if ($book->update(['deleted_at' => now()])) {
            return redirect()->route('book.index')
                ->with('success', 'Book successfully deleted.');
        } else {
            return redirect()->route('book.index')->with('error', 'Failed to delete book!');
        }
    }

}
