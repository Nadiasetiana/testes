<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Http\Requests\StoreBookRequest;
use App\Http\Resources\BookResource;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('member')->paginate(10);

        return BookResource::collection($books);
    }

    public function show(Book $book)
    {
        return new BookResource($book->load('member'));
    }

    public function store(StoreBookRequest $request)
    {
    $data = $request->validated();

    if ($request->hasFile('file_path')) {
        $data['file_path'] = $request->file('file_path')
            ->store('covers', 'public');
    }

    $book = Book::create($data);

    return (new BookResource($book))
        ->response()
        ->setStatusCode(201);
    }

    public function update(StoreBookRequest $request, Book $book)
    {
        $data = $request->validated();

        if ($request->hasFile('file_path')) {
            $newPath = $request->file('file_path')
                ->store('covers', 'public');

            if ($book->file_path) {
                Storage::disk('public')->delete($book->file_path);
            }

            $data['file_path'] = $newPath;
        }

        $book->update($data);

        return new BookResource($book);
    }

    public function destroy(Book $book)
    {
        if ($book->file_path) {
            Storage::disk('public')->delete($book->file_path);
        }

        $book->delete();

        return response()->json([
            'message' => 'Buku berhasil dihapus'
        ]);
    }
}