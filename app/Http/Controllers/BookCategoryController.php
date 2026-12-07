<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookCategoryController extends Controller
{
    public function attach(Request $request , $id)
    {
        $data = $request->validate([
            'category_ids' => 'required|array',
            'category_ids.*' => 'required|exists:categories,id'
        ]);

        $book = Book::findOrFail($id);

        $book->categories()->deattach($data['category_ids']);

        return response()->json($book->load('categories'));
    }
}
