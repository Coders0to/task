<?php

namespace App\Repositories\Interfaces;

interface BookRepositoryInterface
{
    public function saveBook($bookData);
    public function getBooks();
    public function updateBook($bookId, $bookData);
    //public function deleteBook($bookId);
}
