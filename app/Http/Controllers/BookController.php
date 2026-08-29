<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Book::with('author');

        if ($request->has('genre')) {
            $query->where('genre', $request->genre);
        }

        if ($request->has('author_id')) {
            $query->where('author_id', $request->author_id);
        }

        if ($request->has('published_year')) {
            $query->where('published_year', $request->published_year);
        }

        return $query->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'genre' => 'nullable|string',
            'published_year' => 'nullable|integer',
            'author_id' => 'required|exists:authors,id',
        ]);

        $book = Book::create($validated);

        return response()->json($book->load('author'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        return $book->load('author');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string',
            'genre' => 'nullable|string',
            'published_year' => 'nullable|integer',
            'author_id' => 'sometimes|exists:authors,id',
        ]);

        $book->update($validated);

        return response()->json($book->load('author'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        $book->delete();

        return response()->json(['message' => 'Book deleted successfully']);
    }
}