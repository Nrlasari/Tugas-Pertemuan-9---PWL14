<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Tambah Buku</h1>
        <p class="text-sm text-gray-500 mt-1">Isi informasi buku baru di bawah ini.</p>
    </div>

    
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="text-base font-semibold text-gray-700">Formulir Tambah Buku</h2>
        </div>

        <form action="<?php echo e(route('books.store')); ?>" method="POST" enctype="multipart/form-data" class="px-6 py-6 space-y-5">
            <?php echo csrf_field(); ?>

            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Judul Buku <span class="text-red-500">*</span>
                </label>
                <input type="text" name="title" value="<?php echo e(old('title')); ?>"
                    class="w-full rounded-lg border <?php echo e($errors->has('title') ? 'border-red-400 bg-red-50' : 'border-gray-300'); ?> px-3 py-2 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition"
                    placeholder="Masukkan judul buku" required>
                <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-red-500"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Penulis <span class="text-red-500">*</span>
                </label>
                <input type="text" name="author" value="<?php echo e(old('author')); ?>"
                    class="w-full rounded-lg border <?php echo e($errors->has('author') ? 'border-red-400 bg-red-50' : 'border-gray-300'); ?> px-3 py-2 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition"
                    placeholder="Nama penulis" required>
                <?php $__errorArgs = ['author'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-red-500"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Tahun Terbit <span class="text-red-500">*</span>
                </label>
                <input type="number" name="year_publish" value="<?php echo e(old('year_publish')); ?>"
                    class="w-full rounded-lg border <?php echo e($errors->has('year_publish') ? 'border-red-400 bg-red-50' : 'border-gray-300'); ?> px-3 py-2 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition"
                    placeholder="contoh: 2023" min="1900" max="2099">
                <?php $__errorArgs = ['year_publish'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-red-500"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Penerbit</label>
                <input type="text" name="publisher" value="<?php echo e(old('publisher')); ?>"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition"
                    placeholder="Nama penerbit">
            </div>

            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kota Terbit</label>
                <input type="text" name="city" value="<?php echo e(old('city')); ?>"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition"
                    placeholder="Kota terbit">
            </div>

            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Buku</label>
                <input type="number" name="quantity" value="<?php echo e(old('quantity', 1)); ?>" min="1"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition"
                    placeholder="Stok buku">
            </div>

            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Kategori Rak Buku <span class="text-red-500">*</span>
                </label>
                <select name="bookshelf_id"
                    class="w-full rounded-lg border <?php echo e($errors->has('bookshelf_id') ? 'border-red-400 bg-red-50' : 'border-gray-300'); ?> px-3 py-2 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition">
                    <option value="">-- Pilih Rak Buku --</option>
                    <?php $__currentLoopData = $bookshelves; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shelf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($shelf->id); ?>" <?php echo e(old('bookshelf_id') == $shelf->id ? 'selected' : ''); ?>>
                            <?php echo e($shelf->code); ?> - <?php echo e($shelf->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['bookshelf_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-red-500"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Kategori Buku <span class="text-red-500">*</span>
                </label>
                <select name="category_id"
                    class="w-full rounded-lg border <?php echo e($errors->has('category_id') ? 'border-red-400 bg-red-50' : 'border-gray-300'); ?> px-3 py-2 text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent transition">
                    <option value="">-- Pilih Kategori Buku --</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cat->id); ?>" <?php echo e(old('category_id') == $cat->id ? 'selected' : ''); ?>>
                            <?php echo e($cat->category); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-red-500"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sampul Buku</label>
                <label class="flex flex-col items-center justify-center w-full h-28 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition">
                    <div class="flex flex-col items-center justify-center pt-4 pb-4">
                        <svg class="w-7 h-7 text-gray-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-xs text-gray-500">Klik untuk upload gambar sampul</p>
                        <p class="text-xs text-gray-400 mt-0.5">PNG, JPG, JPEG (maks. 2MB)</p>
                    </div>
                    <input type="file" name="cover" class="hidden" accept="image/*"
                        onchange="document.getElementById('file-name').textContent = this.files[0]?.name ?? ''">
                </label>
                <p id="file-name" class="text-xs text-indigo-600 mt-1"></p>
            </div>

            
            <div class="border-t border-gray-100 pt-4 flex items-center justify-between gap-3">
                <a href="<?php echo e(route('books.index')); ?>"
                    class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 transition">
                    Batal
                </a>
                <div class="flex gap-2">
                    <button type="submit" name="action" value="create_another"
                        class="px-4 py-2 rounded-lg text-sm font-medium text-indigo-700 border border-indigo-300 bg-indigo-50 hover:bg-indigo-100 transition">
                        Simpan & Tambah Lagi
                    </button>
                    <button type="submit" name="action" value="save"
                        class="px-5 py-2 rounded-lg text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-400 focus:ring-offset-1 transition">
                        Simpan
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\siperpus-pwl14\resources\views/books/create.blade.php ENDPATH**/ ?>