<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | CMS Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 min-h-screen text-gray-900">

    <nav class="bg-white border-b border-gray-100 p-4 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="text-xl font-bold text-indigo-600 tracking-tight flex items-center gap-2">
                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white text-xs font-black">CMS</div>
                Platform
            </div>
            
            <div class="flex items-center gap-4 sm:gap-6">
                <div class="text-right hidden sm:block">
                    <span class="block text-sm font-bold text-gray-900"><?php echo e(Auth::user()->username); ?></span>
                    <span class="block text-[10px] uppercase text-indigo-500 font-bold tracking-widest"><?php echo e(str_replace('_', ' ', Auth::user()->role)); ?></span>
                </div>

                <?php if(Auth::user()->role === 'admin'): ?>
                <a href="<?php echo e(route('admin.users.index')); ?>" class="text-xs font-bold bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition shadow-md shadow-indigo-100">
                    Manage Users
                </a>
                <?php endif; ?>

                <form action="<?php echo e(route('logout')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="text-xs font-bold bg-gray-100 px-4 py-2 rounded-lg hover:bg-red-50 hover:text-red-600 transition">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <?php if(session('success')): ?>
    <div class="max-w-7xl mx-auto px-6 mt-6">
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-600 px-4 py-3 rounded-xl font-bold text-sm">
            <?php echo e(session('success')); ?>

        </div>
    </div>
    <?php endif; ?>

    <main class="max-w-7xl mx-auto py-10 px-6 grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-indigo-600 p-10 rounded-[2.5rem] text-white shadow-xl shadow-indigo-100">
                <h1 class="text-4xl font-black italic tracking-tight">Hello, <?php echo e(ucfirst(Auth::user()->role)); ?>! 👋</h1>
                <p class="text-indigo-100 mt-2 text-lg font-medium">You are logged in as a <b><?php echo e(ucfirst(str_replace('_', ' ', Auth::user()->role))); ?></b>.</p>
            </div>

            <?php if(in_array(Auth::user()->role, ['admin', 'author', 'content_creator', 'editor'])): ?>
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <h2 class="text-lg font-bold mb-6 flex items-center gap-2">
                    <span class="w-2 h-6 bg-indigo-600 rounded-full"></span>
                    Publish New Entry
                </h2>
                <form action="<?php echo e(route('content.store')); ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                    <?php echo csrf_field(); ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <input type="text" name="title" placeholder="Title" required class="w-full p-4 rounded-xl border border-gray-100 bg-gray-50 outline-none focus:border-indigo-400 transition">
                        <select name="category_id" required class="w-full p-4 rounded-xl border border-gray-100 bg-gray-50 outline-none focus:border-indigo-400 bg-white transition text-sm">
                            <option value="" disabled selected>Select Category</option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($cat->id); ?>"><?php echo e($cat->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <textarea name="body" placeholder="Content details..." required class="w-full p-4 rounded-xl border border-gray-100 bg-gray-50 outline-none focus:border-indigo-400 transition h-40 resize-none"></textarea>
                    <input type="file" name="image" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
                    <button class="w-full bg-gray-900 text-white font-bold py-4 rounded-xl hover:bg-black transition shadow-lg">Publish Content</button>
                </form>
            </div>
            <?php endif; ?>

            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm min-h-[400px]">
                <div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
                    <h2 class="text-2xl font-black italic text-gray-800">Recent Activity</h2>
                    <form action="<?php echo e(route('dashboard')); ?>" method="GET" class="relative w-full md:w-64 mt-4 md:mt-0">
                        <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search topics..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-100 bg-gray-50 text-sm outline-none focus:border-indigo-400">
                    </form>
                </div>

                <div class="space-y-6">
                    <?php $__empty_1 = true; $__currentLoopData = $contents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex flex-col md:flex-row gap-6 p-4 rounded-3xl border border-gray-50 hover:bg-gray-50 transition group">
                        <div class="w-full md:w-48 h-32 rounded-2xl bg-gray-100 overflow-hidden shrink-0 shadow-sm">
                            <?php if($entry->image): ?>
                                <img src="<?php echo e(asset('storage/' . $entry->image)); ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-gray-300 italic text-xs">No Image</div>
                            <?php endif; ?>
                        </div>

                        <div class="flex-1">
                            <span class="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-600 text-[10px] font-black uppercase"><?php echo e($entry->category->name ?? 'General'); ?></span>
                            <a href="<?php echo e(route('content.show', $entry->id)); ?>" class="font-bold text-gray-900 text-xl block mt-2 hover:text-indigo-600"><?php echo e($entry->title); ?></a>
                            <div class="mt-4 text-gray-400 text-[10px] font-bold uppercase tracking-widest flex items-center gap-4">
                                <span><?php echo e($entry->comments->count()); ?> Comments</span>
                                <span>By <?php echo e($entry->user->username); ?></span>
                            </div>
                        </div>
                        
                        <?php if(Auth::id() == $entry->user_id || Auth::user()->role == 'admin'): ?>
                        <div class="flex items-center gap-2">
                            <a href="<?php echo e(route('content.edit', $entry->id)); ?>" class="p-2 text-gray-300 hover:text-indigo-600"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></a>
                            <form action="<?php echo e(route('content.destroy', $entry->id)); ?>" method="POST" onsubmit="return confirm('Delete post?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="p-2 text-gray-300 hover:text-red-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button>
                            </form>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-center py-20 text-gray-400 italic">No publications found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white p-8 rounded-[2rem] border border-gray-100 shadow-sm">
                <h3 class="text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-6">Topic Filter</h3>
                <div class="space-y-3">
                    <a href="<?php echo e(route('dashboard')); ?>" class="flex justify-between items-center p-4 rounded-2xl text-sm font-black <?php echo e(!request('category') ? 'bg-indigo-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-50'); ?>">
                        <span>All Topics</span>
                        <span>(<?php echo e($totalCount); ?>)</span>
                    </a>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('dashboard', ['category' => $cat->id])); ?>" class="flex justify-between items-center p-4 rounded-2xl text-sm font-black <?php echo e(request('category') == $cat->id ? 'bg-indigo-600 text-white shadow-lg' : 'text-gray-600 hover:bg-gray-50'); ?>">
                            <span><?php echo e($cat->name); ?></span>
                            <span class="text-[10px] opacity-60"><?php echo e(\App\Models\Content::where('category_id', $cat->id)->count()); ?></span>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </main>
</body>
</html><?php /**PATH C:\Users\Administrator\Desktop\laravel\Nacasabug_firstlaravel\cms-app\resources\views/dashboard.blade.php ENDPATH**/ ?>