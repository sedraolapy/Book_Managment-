<?php

namespace App\Http\Controllers;

use App\Http\Requests\Books\StoreBookRequest;
use App\Models\Author;
use App\Models\Book;
use Illuminate\Http\Request;

class AuthorBookController extends Controller
{
    public function index($id){
        $author = Author::findOrFail($id);
        // $books = Book::where('author_id',$author->id)->get();
        $books = $author->books()->get();
        return response()->json($books);
    }

    public function store(StoreBookRequest $request, $id)
    {
        $data = $request->validated();
        $author = Author::findOrFail($id);
        $book = $author->books()->create($data);
        return response()->json($book);
    }
}
