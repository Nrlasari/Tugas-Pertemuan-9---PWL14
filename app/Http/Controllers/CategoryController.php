<?php
namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index() {
        $categories = Category::with('books')->get();
        return view('categories.index', compact('categories'));
    }
    public function create() {
        return view('categories.create');
    }
    public function store(Request $request) {
        $request->validate(['category' => 'required|unique:categories,category|max:100']);
        Category::create($request->all());
        return redirect('/categories')->with('success', 'Kategori berhasil ditambahkan!');
    }
    public function edit(Category $category) {
        return view('categories.edit', compact('category'));
    }
    public function update(Request $request, Category $category) {
        $request->validate(['category' => 'required|max:100|unique:categories,category,'.$category->id]);
        $category->update($request->all());
        return redirect('/categories')->with('success', 'Kategori berhasil diupdate!');
    }
    public function destroy(Category $category) {
        $category->delete();
        return redirect('/categories')->with('success', 'Kategori berhasil dihapus!');
    }
}
