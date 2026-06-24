@extends('layouts.app')
@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h2 class="text-2xl font-bold mb-6">Daftar Kategori</h2>
                <div class="mb-4">
                    <a href="{{ route('categories.create') }}" class="px-4 py-2 border border-gray-800 text-gray-800 rounded hover:bg-gray-100 text-sm font-medium uppercase">TAMBAH KATEGORI</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="border-b">
                                <th class="py-3 px-4 text-xs text-gray-500 uppercase">NO</th>
                                <th class="py-3 px-4 text-xs text-gray-500 uppercase">KATEGORI</th>
                                <th class="py-3 px-4 text-xs text-gray-500 uppercase">JUMLAH BUKU</th>
                                <th class="py-3 px-4 text-xs text-gray-500 uppercase">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $cat)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-4 px-4">{{ $loop->iteration }}</td>
                                <td class="py-4 px-4">{{ $cat->category }}</td>
                                <td class="py-4 px-4">{{ $cat->books->count() }}</td>
                                <td class="py-4 px-4">
                                    <div class="flex gap-2">
                                        <a href="{{ route('categories.edit', $cat) }}" class="px-3 py-1 bg-yellow-500 text-white rounded text-xs font-medium uppercase hover:bg-yellow-600">EDIT</a>
                                        <form action="{{ route('categories.destroy', $cat) }}" method="POST" id="del-cat-{{ $cat->id }}">
                                            @csrf @method('DELETE')
                                            <button type="button" onclick="confirmDelete({{ $cat->id }})" class="px-3 py-1 bg-red-600 text-white rounded text-xs font-medium uppercase hover:bg-red-700">HAPUS</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="py-8 text-center text-gray-400">Belum ada kategori</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function confirmDelete(id) {
    Swal.fire({ title: 'Hapus Kategori?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#dc2626', confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal' })
    .then((result) => { if (result.isConfirmed) document.getElementById('del-cat-' + id).submit(); });
}
</script>
@endsection
