<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookshelfController;

Route::get('/', function () {
    return view('welcome');
});

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('books.index');
    })->name('dashboard');

    Route::get('/books/pdf',      [BookController::class, 'pdf'])->name('books.pdf');
    Route::get('/books/export',   [BookController::class, 'export'])->name('books.export');
    Route::post('/books/import',  [BookController::class, 'import'])->name('books.import');
    Route::get('/books/template', [BookController::class, 'template'])->name('books.template');
    Route::resource('books',      BookController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('bookshelves', BookshelfController::class);
});
