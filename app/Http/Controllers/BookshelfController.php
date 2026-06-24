<?php
namespace App\Http\Controllers;
use App\Models\Bookshelf;
use Illuminate\Http\Request;

class BookshelfController extends Controller
{
    public function index() {
        $bookshelves = Bookshelf::with('books')->get();
        return view('bookshelves.index', compact('bookshelves'));
    }
    public function create() {
        return view('bookshelves.create');
    }
    public function store(Request $request) {
        $request->validate(['code' => 'required|unique:bookshelves,code|max:10', 'name' => 'required|max:100']);
        Bookshelf::create($request->all());
        return redirect('/bookshelves')->with('success', 'Rak berhasil ditambahkan!');
    }
    public function edit(Bookshelf $bookshelf) {
        return view('bookshelves.edit', compact('bookshelf'));
    }
    public function update(Request $request, Bookshelf $bookshelf) {
        $request->validate(['code' => 'required|max:10|unique:bookshelves,code,'.$bookshelf->id, 'name' => 'required|max:100']);
        $bookshelf->update($request->all());
        return redirect('/bookshelves')->with('success', 'Rak berhasil diupdate!');
    }
    public function destroy(Bookshelf $bookshelf) {
        $bookshelf->delete();
        return redirect('/bookshelves')->with('success', 'Rak berhasil dihapus!');
    }
}
