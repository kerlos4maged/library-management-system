<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    //
    public function index()
    {
        $users = User::with('books')->get();


        // convert format of users to include books count and books details
        $users = $users->map(function ($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'books_count' => $user->books->count(),
                'books' => $user->books->map(function ($book) {
                    return [
                        'id' => $book->id,
                        'title' => $book->title,
                        'author' => $book->author,
                        'borrow_info' => [
                            'borrowed_at' => $book->borrow_info->borrowed_at,
                            'returned_at' => $book->borrow_info->returned_at,
                            'is_returned' => (bool) $book->borrow_info->is_returned, // ← هنا
                        ]
                    ];
                })
            ];
        });


        return response()->json([
            'status' => 'Success',
            'users' => $users
        ]);
    }
    public function store(Request $request)
    {

        try {
            $request->validate([
                'name' => 'required',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:6'
            ]);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password)
            ]);

            return response()->json([
                'status' => 'User created successfully',
                'user' => $user
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'Failed to create user',
                'error' => $th->getMessage()
            ], $th->getCode() ?: 500);
        }

    }

    public function borrowBook(int $user_id, int $book_id)
    {
        $user = User::find($user_id);
        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found'
            ], 404);
        }

        $book = Book::find($book_id);
        if (!$book) {
            return response()->json([
                'status' => 'error',
                'message' => 'Book not found'
            ], 404);
        }

        // check if the user already borrowed the book
        if ($user->books()->where('book_id', $book_id)->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Book already borrowed'
            ], 409);
        }

        $user->books()->attach($book_id, [
            'borrowed_at' => now(),
            'is_returned' => false,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Book borrowed successfully'
        ], 201);
    }

    public function returnBook(int $user_id, int $book_id)
    {
        $user = User::find($user_id);
        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found'
            ], 404);
        }

        $book = Book::find($book_id);
        if (!$book) {
            return response()->json([
                'status' => 'error',
                'message' => 'Book not found'
            ], 404);
        }

        // check if the user already borrowed the book
        if (!$user->books()->where('book_id', $book_id)->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Book not borrowed by this user'
            ], 409);
        }

        $user->books()->updateExistingPivot($book_id, [
            'returned_at' => now(),
            'is_returned' => true,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Book returned successfully'
        ], 200);
    }
}
