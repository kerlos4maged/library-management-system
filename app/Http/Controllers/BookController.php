<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    //
    public function index()
    {
        $books = Book::all();
        return response()->json([
            'message' => 'List of books',
            'books number in library' => $books->count(),
            'books' => $books
        ]);
    }

    public function store(Request $request)
    {

        try {
            $request->validate([
                'title' => 'required',
                'author' => 'required'
            ]);

            $book = Book::create([
                'title' => $request->title,
                'author' => $request->author
            ]);

            return response()->json([
                'message' => 'Book created successfully',
                'book' => $book
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // الـ Validation errors
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);

        } catch (\Throwable $th) {
            // أي خطأ آخر
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while creating the book',
                'error' => $th->getMessage(),
            ], $th->getCode() ?: 500);
        }


    }
}
