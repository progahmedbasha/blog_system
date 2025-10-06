<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Http\Resources\BookResource;
use App\Traits\ApiResponseTrait;

class BookController extends Controller
{
    use ApiResponseTrait;

    public function index()
    {
        $books = Book::latest()->get();
        return $this->successResponse(BookResource::collection($books));
    }

    public function show(Book $book)
    {
        return $this->successResponse(new BookResource($book));
    }
}
