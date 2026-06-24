<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Bookshelf;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with(['category', 'bookshelf'])->get();
        return view('books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::all();
        $bookshelves = Bookshelf::all();

        return view('books.create', compact('categories', 'bookshelves'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|max:100',
            'author'       => 'required|max:32',
            'year_publish' => 'required|integer|min:1900|max:2099',
            'category_id'  => 'required|exists:categories,id',
            'bookshelf_id' => 'required|exists:bookshelves,id',
            'cover'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except(['cover', 'action', '_token']);

        if ($request->hasFile('cover')) {
            $file     = $request->file('cover');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());

            $file->move(public_path('covers'), $filename);

            $data['cover'] = $filename;
        }

        Book::create($data);

        if ($request->input('action') === 'create_another') {
            return redirect()->route('books.create')->with('success', 'Buku berhasil ditambahkan! Silakan tambah lagi.');
        }

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit(Book $book)
    {
        $categories  = Category::all();
        $bookshelves = Bookshelf::all();

        return view('books.edit', compact('book', 'categories', 'bookshelves'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title'        => 'required|max:100',
            'author'       => 'required|max:32',
            'year_publish' => 'required|integer|min:1900|max:2099',
            'category_id'  => 'required|exists:categories,id',
            'bookshelf_id' => 'required|exists:bookshelves,id',
            'cover'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except(['cover', '_method', '_token']);

        if ($request->hasFile('cover')) {
            if ($book->cover && $book->cover !== 'default.jpg') {
                $oldPath = public_path('covers/' . $book->cover);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            $file     = $request->file('cover');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('covers'), $filename);

            $data['cover'] = $filename;
        }

        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Buku berhasil diupdate!');
    }

    public function destroy(Book $book)
    {
        if ($book->cover && $book->cover !== 'default.jpg') {
            $path = public_path('covers/' . $book->cover);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus!');
    }
}
