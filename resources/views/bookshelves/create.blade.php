```php
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tambah Rak Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
                <div class="p-8">

                    <form method="POST" action="{{ route('bookshelves.store') }}">
                        @csrf

                        <div class="mb-6">
                            <label for="code" class="block text-sm text-gray-500 dark:text-gray-400 mb-1">
                                Kode Rak
                            </label>

                            <input
                                id="code"
                                type="text"
                                name="code"
                                value="{{ old('code') }}"
                                required
                                class="w-full border-0 border-b border-gray-300 dark:border-gray-600 focus:border-indigo-500 focus:ring-0 py-2 px-0 text-sm bg-transparent outline-none dark:text-white"
                            >

                            @error('code')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="mb-8">
                            <label for="name" class="block text-sm text-gray-500 dark:text-gray-400 mb-1">
                                Nama Rak
                            </label>

                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                class="w-full border-0 border-b border-gray-300 dark:border-gray-600 focus:border-indigo-500 focus:ring-0 py-2 px-0 text-sm bg-transparent outline-none dark:text-white"
                            >

                            @error('name')
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="flex gap-3">
                            <a
                                href="{{ route('bookshelves.index') }}"
                                class="px-6 py-2 border border-gray-800 dark:border-gray-300 text-gray-800 dark:text-gray-300 rounded text-sm font-medium uppercase hover:bg-gray-100 dark:hover:bg-gray-700"
                            >
                                Cancel
                            </a>

                            <button
                                type="submit"
                                class="px-6 py-2 bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 rounded text-sm font-medium uppercase hover:bg-gray-700"
                            >
                                Simpan
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
```
