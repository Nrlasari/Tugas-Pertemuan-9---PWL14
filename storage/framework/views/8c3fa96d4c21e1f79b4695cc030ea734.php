<?php $__env->startSection('content'); ?>
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-8">
                <h2 class="text-xl font-semibold mb-8 dark:text-white">Formulir Edit Buku</h2>
                <form action="<?php echo e(route('books.update', $book)); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                    <div class="mb-6">
                        <label class="block text-sm text-gray-500 dark:text-gray-400 mb-1">Judul Buku</label>
                        <input type="text" name="title" value="<?php echo e(old('title', $book->title)); ?>" required class="w-full border-0 border-b border-gray-300 dark:border-gray-600 focus:border-indigo-500 focus:ring-0 py-2 px-0 text-sm bg-transparent outline-none dark:text-white">
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm text-gray-500 dark:text-gray-400 mb-1">Penulis</label>
                        <input type="text" name="author" value="<?php echo e(old('author', $book->author)); ?>" required class="w-full border-0 border-b border-gray-300 dark:border-gray-600 focus:border-indigo-500 focus:ring-0 py-2 px-0 text-sm bg-transparent outline-none dark:text-white">
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm text-gray-500 dark:text-gray-400 mb-1">Tahun Terbit</label>
                        <input type="number" name="year_publish" value="<?php echo e(old('year_publish', $book->year_publish)); ?>" class="w-full border-0 border-b border-gray-300 dark:border-gray-600 focus:border-indigo-500 focus:ring-0 py-2 px-0 text-sm bg-transparent outline-none dark:text-white">
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm text-gray-500 dark:text-gray-400 mb-1">Penerbit</label>
                        <input type="text" name="publisher" value="<?php echo e(old('publisher', $book->publisher)); ?>" class="w-full border-0 border-b border-gray-300 dark:border-gray-600 focus:border-indigo-500 focus:ring-0 py-2 px-0 text-sm bg-transparent outline-none dark:text-white">
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm text-gray-500 dark:text-gray-400 mb-1">Kota Terbit</label>
                        <input type="text" name="city" value="<?php echo e(old('city', $book->city)); ?>" class="w-full border-0 border-b border-gray-300 dark:border-gray-600 focus:border-indigo-500 focus:ring-0 py-2 px-0 text-sm bg-transparent outline-none dark:text-white">
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm text-gray-500 dark:text-gray-400 mb-1">Jumlah Buku</label>
                        <input type="number" name="quantity" value="<?php echo e(old('quantity', $book->quantity)); ?>" min="1" class="w-full border-0 border-b border-gray-300 dark:border-gray-600 focus:border-indigo-500 focus:ring-0 py-2 px-0 text-sm bg-transparent outline-none dark:text-white">
                    </div>

                    
                    <div class="mb-6">
                        <label class="block text-sm text-gray-500 dark:text-gray-400 mb-1">Kategori Buku</label>
                        <select name="category_id" class="w-full border-0 border-b border-gray-300 dark:border-gray-600 py-2 px-0 text-sm bg-transparent outline-none dark:text-white dark:bg-gray-800">
                            <option value="">Open this select menu</option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cat->id); ?>" <?php echo e($book->category_id == $cat->id ? 'selected' : ''); ?>><?php echo e($cat->category); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    
                    <div class="mb-6">
                        <label class="block text-sm text-gray-500 dark:text-gray-400 mb-1">Kategori Rak Buku</label>
                        <select name="bookshelf_id" class="w-full border-0 border-b border-gray-300 dark:border-gray-600 py-2 px-0 text-sm bg-transparent outline-none dark:text-white dark:bg-gray-800">
                            <option value="">Open this select menu</option>
                            <?php $__currentLoopData = $bookshelves; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shelf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($shelf->id); ?>" <?php echo e($book->bookshelf_id == $shelf->id ? 'selected' : ''); ?>><?php echo e($shelf->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm text-gray-500 dark:text-gray-400 mb-1">Halaman Sampul Depan</label>
                        <?php if($book->cover): ?>
                        <div class="mb-2">
                            <img src="<?php echo e(asset('storage/cover_buku/'.$book->cover)); ?>" class="w-16 h-20 object-cover rounded">
                        </div>
                        <?php endif; ?>
                        <input type="file" name="cover" accept="image/*" class="block w-full text-sm text-gray-500 dark:text-gray-400 mt-1">
                    </div>
                    <div class="flex gap-3">
                        <a href="<?php echo e(route('books.index')); ?>" class="px-6 py-2 border border-gray-800 dark:border-gray-300 text-gray-800 dark:text-gray-300 rounded text-sm font-medium uppercase hover:bg-gray-100 dark:hover:bg-gray-700">CANCEL</a>
                        <button type="submit" class="px-6 py-2 bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 rounded text-sm font-medium uppercase hover:bg-gray-700">UPDATE</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\siperpus-pwl14\resources\views/books/edit.blade.php ENDPATH**/ ?>