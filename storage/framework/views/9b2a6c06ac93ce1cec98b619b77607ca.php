<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold mb-6 dark:text-white">Daftar Buku</h2>

        <div class="mb-4 flex gap-2 flex-wrap">
            <a href="<?php echo e(route('books.create')); ?>" class="px-4 py-2 border border-gray-300 dark:border-gray-500 text-gray-700 dark:text-gray-300 rounded hover:bg-gray-100 dark:hover:bg-gray-700 text-sm font-semibold uppercase tracking-widest">TAMBAH DATA BUKU</a>
            <a href="<?php echo e(route('books.pdf')); ?>" class="px-4 py-2 border border-gray-300 dark:border-gray-500 text-gray-700 dark:text-gray-300 rounded hover:bg-gray-100 dark:hover:bg-gray-700 text-sm font-semibold uppercase tracking-widest">PRINT PDF</a>
            <a href="<?php echo e(route('books.export')); ?>" class="px-4 py-2 border border-gray-300 dark:border-gray-500 text-gray-700 dark:text-gray-300 rounded hover:bg-gray-100 dark:hover:bg-gray-700 text-sm font-semibold uppercase tracking-widest">EXPORT EXCEL</a>
            <button onclick="document.getElementById('importModal').classList.remove('hidden')" class="px-4 py-2 border border-gray-300 dark:border-gray-500 text-gray-700 dark:text-gray-300 rounded hover:bg-gray-100 dark:hover:bg-gray-700 text-sm font-semibold uppercase tracking-widest">IMPORT EXCEL</button>
        </div>

        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="border-b dark:border-gray-700">
                            <th class="py-3 px-4 text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">NO</th>
                            <th class="py-3 px-4 text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">JUDUL</th>
                            <th class="py-3 px-4 text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">PENULIS</th>
                            <th class="py-3 px-4 text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">TAHUN</th>
                            <th class="py-3 px-4 text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">PENERBIT</th>
                            <th class="py-3 px-4 text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">KOTA</th>
                            <th class="py-3 px-4 text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">COVER</th>
                            <th class="py-3 px-4 text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">KUANTITAS</th>
                            <th class="py-3 px-4 text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <?php $__empty_1 = true; $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="py-4 px-4 text-gray-900 dark:text-gray-100"><?php echo e($loop->iteration); ?></td>
                            <td class="py-4 px-4 text-gray-900 dark:text-gray-100"><?php echo e($book->title); ?></td>
                            <td class="py-4 px-4 text-gray-900 dark:text-gray-100"><?php echo e($book->author); ?></td>
                            <td class="py-4 px-4 text-gray-900 dark:text-gray-100"><?php echo e($book->year_publish); ?></td>
                            <td class="py-4 px-4 text-gray-900 dark:text-gray-100"><?php echo e($book->publisher ?? '-'); ?></td>
                            <td class="py-4 px-4 text-gray-900 dark:text-gray-100"><?php echo e($book->city ?? '-'); ?></td>
                            <td class="py-4 px-4">
                                <?php if($book->cover && file_exists(public_path('covers/'.$book->cover))): ?>
                                    <img src="<?php echo e(asset('covers/'.$book->cover)); ?>" class="w-12 h-16 object-cover rounded">
                                <?php else: ?>
                                    <span class="text-gray-400 text-xs">No Cover</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-4 px-4 text-gray-900 dark:text-gray-100"><?php echo e($book->quantity ?? 0); ?></td>
                            <td class="py-4 px-4">
                                <div class="flex gap-2">
                                    <a href="<?php echo e(route('books.edit', $book)); ?>" class="px-3 py-1 bg-yellow-500 text-white rounded text-xs font-semibold uppercase hover:bg-yellow-600">EDIT</a>
                                    <form action="<?php echo e(route('books.destroy', $book)); ?>" method="POST" id="del-<?php echo e($book->id); ?>">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="button" onclick="confirmDelete(<?php echo e($book->id); ?>)" class="px-3 py-1 bg-red-600 text-white rounded text-xs font-semibold uppercase hover:bg-red-700">HAPUS</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="9" class="py-8 text-center text-gray-400">Belum ada data buku</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Import Modal -->
<div id="importModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl p-6 w-full max-w-md">
        <h3 class="text-lg font-bold mb-4 dark:text-white">Import Excel</h3>
        <form action="<?php echo e(route('books.import')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Pilih File Excel (.xlsx)</label>
                <input type="file" name="file" accept=".xlsx,.xls" required class="block w-full text-sm text-gray-500 border border-gray-300 rounded p-2">
            </div>
            <a href="<?php echo e(route('books.template')); ?>" class="text-indigo-600 text-sm hover:underline">⬇️ Download Template</a>
            <div class="flex gap-2 mt-4 justify-end">
                <button type="button" onclick="document.getElementById('importModal').classList.add('hidden')" class="px-4 py-2 border border-gray-300 rounded text-sm dark:text-gray-300">Batal</button>
                <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded text-sm">Import</button>
            </div>
        </form>
    </div>
</div>

<script>
function confirmDelete(id) {
    Swal.fire({
        title: 'Hapus Buku?', text: 'Data tidak bisa dikembalikan!', icon: 'warning',
        showCancelButton: true, confirmButtonColor: '#dc2626', cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal'
    }).then((result) => { if (result.isConfirmed) document.getElementById('del-' + id).submit(); });
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\siperpus-pwl14\resources\views/books/index.blade.php ENDPATH**/ ?>