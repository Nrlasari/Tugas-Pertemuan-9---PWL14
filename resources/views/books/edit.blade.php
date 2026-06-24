@extends('layouts.app')
@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-8">
                <h2 class="text-xl font-semibold mb-8 dark:text-white">Formulir Edit Buku</h2>
                <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="mb-6">
                        <label class="block text-sm text-gray-500 dark:text-gray-400 mb-1">Judul Buku</label>
                        <input type="text" name="title" value="{{ old('title', $book->title) }}" required class="w-full border-0 border-b border-gray-300 dark:border-gray-600 focus:border-indigo-500 focus:ring-0 py-2 px-0 text-sm bg-transparent outline-none dark:text-white">
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm text-gray-500 dark:text-gray-400 mb-1">Penulis</label>
                        <input type="text" name="author" value="{{ old('author', $book->author) }}" required class="w-full border-0 border-b border-gray-300 dark:border-gray-600 focus:border-indigo-500 focus:ring-0 py-2 px-0 text-sm bg-transparent outline-none dark:text-white">
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm text-gray-500 dark:text-gray-400 mb-1">Tahun Terbit</label>
                        <input type="number" name="year_publish" value="{{ old('year_publish', $book->year_publish) }}" class="w-full border-0 border-b border-gray-300 dark:border-gray-600 focus:border-indigo-500 focus:ring-0 py-2 px-0 text-sm bg-transparent outline-none dark:text-white">
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm text-gray-500 dark:text-gray-400 mb-1">Penerbit</label>
                        <input type="text" name="publisher" value="{{ old('publisher', $book->publisher) }}" class="w-full border-0 border-b border-gray-300 dark:border-gray-600 focus:border-indigo-500 focus:ring-0 py-2 px-0 text-sm bg-transparent outline-none dark:text-white">
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm text-gray-500 dark:text-gray-400 mb-1">Kota Terbit</label>
                        <input type="text" name="city" value="{{ old('city', $book->city) }}" class="w-full border-0 border-b border-gray-300 dark:border-gray-600 focus:border-indigo-500 focus:ring-0 py-2 px-0 text-sm bg-transparent outline-none dark:text-white">
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm text-gray-500 dark:text-gray-400 mb-1">Jumlah Buku</label>
                        <input type="number" name="quantity" value="{{ old('quantity', $book->quantity) }}" min="1" class="w-full border-0 border-b border-gray-300 dark:border-gray-600 focus:border-indigo-500 focus:ring-0 py-2 px-0 text-sm bg-transparent outline-none dark:text-white">
                    </div>

                    {{-- Kategori Buku dulu (sama seperti create) --}}
                    <div class="mb-6">
                        <label class="block text-sm text-gray-500 dark:text-gray-400 mb-1">Kategori Buku</label>
                        <select name="category_id" class="w-full border-0 border-b border-gray-300 dark:border-gray-600 py-2 px-0 text-sm bg-transparent outline-none dark:text-white dark:bg-gray-800">
                            <option value="">Open this select menu</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $book->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->category }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Kategori Rak Buku setelah Kategori Buku --}}
                    <div class="mb-6">
                        <label class="block text-sm text-gray-500 dark:text-gray-400 mb-1">Kategori Rak Buku</label>
                        <select name="bookshelf_id" class="w-full border-0 border-b border-gray-300 dark:border-gray-600 py-2 px-0 text-sm bg-transparent outline-none dark:text-white dark:bg-gray-800">
                            <option value="">Open this select menu</option>
                            @foreach($bookshelves as $shelf)
                            <option value="{{ $shelf->id }}" {{ $book->bookshelf_id == $shelf->id ? 'selected' : '' }}>{{ $shelf->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm text-gray-500 dark:text-gray-400 mb-1">Halaman Sampul Depan</label>
                        @if($book->cover)
                        <div class="mb-2">
                            <img src="{{ asset('storage/cover_buku/'.$book->cover) }}" class="w-16 h-20 object-cover rounded">
                        </div>
                        @endif
                        <input type="file" name="cover" accept="image/*" class="block w-full text-sm text-gray-500 dark:text-gray-400 mt-1">
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('books.index') }}" class="px-6 py-2 border border-gray-800 dark:border-gray-300 text-gray-800 dark:text-gray-300 rounded text-sm font-medium uppercase hover:bg-gray-100 dark:hover:bg-gray-700">CANCEL</a>
                        <button type="submit" class="px-6 py-2 bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 rounded text-sm font-medium uppercase hover:bg-gray-700">UPDATE</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection