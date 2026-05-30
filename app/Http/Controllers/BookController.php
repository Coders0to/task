<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Repositories\Interfaces\BookRepositoryInterface;
class BookController extends Controller
{
    public function __construct(BookRepositoryInterface $bookRepository)
    {
        $this->bookRepository = $bookRepository;
    }
    public function saveBook(Request $request)
    {
        try {
            return $this->bookRepository->saveBook($request);       
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to register book',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function getBooks(Request $request)
    {
        try {
            $books = $this->bookRepository->getBooks();
            return response()->json([
                'message' => 'Books retrieved successfully',
                'books' => $books
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to retrieve books',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function fetchOneBook($book_id)
    {
        try {

            $book = $this->bookRepository->fetchOneBook($book_id);
            if (!$book) {
                return response()->json([
                    'message' => 'Book not found'
                ], 404); 
            }
            return response()->json([
                'message' => 'Book retrieved successfully',
                'book' => $book
            ], 200);       

        }
        catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to retrieve book',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function updateBook(Request $request, $book_id){
        try {
            return $this->bookRepository->updateBook($request, $book_id);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to update book',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function getProfile(Request $request)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            return response()->json([
                'status' => true,
                'message' => 'User profile retrieved successfully',
                'user' => $user
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to retrieve user profile',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function deleteBook($book_id)
    {
        try {
            $book = Book::find($book_id);
            if (!$book) {
                return response()->json([
                    'message' => 'Book not found'
                ], 404); 
            }
            $book->delete();
            return response()->json([
                'message' => 'Book deleted successfully'
            ], 200);       
        }
        catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to delete book',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
