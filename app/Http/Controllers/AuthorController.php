<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;

class AuthorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index()
{
    return Author::all();
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string',
        'nationality' => 'nullable|string',
        'birth_date' => 'nullable|date',
    ]);

    $author = Author::create($validated);

    return response()->json($author, 201);
}
    /**
     * Display the specified resource.
     */
    public function show(Author $author)
{
    return $author;
}

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, Author $author)
{
    $validated = $request->validate([
        'name' => 'sometimes|required|string',
        'nationality' => 'nullable|string',
        'birth_date' => 'nullable|date',
    ]);

    $author->update($validated);

    return response()->json($author);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Author $author)
{
    $author->delete();

    return response()->json(['message' => 'Author deleted successfully']);
}
}
