<?php
namespace App\Repositories;
use Illuminate\Support\Facades\Session;
use App\Repositories\Interfaces\BookRepositoryInterface;
use App\Models\Book;
use Illuminate\Validation\Rule;
class BookRepository implements BookRepositoryInterface
{
    public function saveBook($bookData){
        $bookData->validate([
            'title' => 'required|unique:books,title',
            'author' => 'required|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'price' => 'required|numeric',
            'published_date' => 'required|date',
        ]);
        $imageName = null;
        
        if ($bookData->hasFile('cover_image')) {
            $image = $bookData->file('cover_image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/books'), $imageName);
        }
        $book = Book::create([
            'title' => $bookData->title,
            'author' => $bookData->author,
            'cover_image' => $imageName,
            'price' => $bookData->price,
            'published_date' => $bookData->published_date,
            ]);

        return response()->json([
            'message' => 'Book registered successfully',
            'book' => $book
        ], 201);
    }
    public function getBooks()
    {
        return Book::select('id', 'title', 'author', 'cover_image', 'price', 'published_date')->get();
    }
    public function fetchOneBook($bookId)
    {
        return Book::select('id', 'title', 'author', 'cover_image', 'price', 'published_date')->find($bookId);
    }
    public function updateBook($bookData, $bookId)
    {
        $book = Book::find($bookId);
        if (!$book) {
            return response()->json([
                'message' => 'Book not found'
            ], 404); 
        }
        $bookData->validate([
            'title' => 'required',Rule::unique('books', 'title')->ignore($bookId),
            'author' => 'required|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'price' => 'required|numeric',
            'published_date' => 'required|date',
        ]);
        $imageName = $book->cover_image;
        
        if ($bookData->hasFile('cover_image')) {
            $image = $bookData->file('cover_image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/books'), $imageName);
        }
        $book->update([
            'title' => $bookData->title,
            'author' => $bookData->author,
            'cover_image' => $imageName,
            'price' => $bookData->price,
            'published_date' => $bookData->published_date,
        ]);

        return response()->json([
            'message' => 'Book updated successfully',
            'book' => $book
        ], 200);
    }
}