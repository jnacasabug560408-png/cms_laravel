<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | CMS Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 text-gray-900 overflow-x-hidden">

    <nav class="p-6">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="text-2xl font-black text-indigo-600 tracking-tighter flex items-center gap-2">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white text-sm">CMS</div>
                Platform
            </div>
            <div class="flex items-center gap-6">
                <a href="<?php echo e(route('login')); ?>" class="font-bold text-sm text-gray-600 hover:text-indigo-600 transition">Login</a>
                <a href="<?php echo e(route('register')); ?>" class="bg-gray-900 text-white px-6 py-3 rounded-xl font-bold text-sm hover:bg-black transition shadow-lg shadow-gray-200">Get Started</a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 pt-20 pb-32">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            
            <div class="space-y-8">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 text-indigo-600 text-[10px] font-black uppercase tracking-widest">
                    <span class="w-2 h-2 bg-indigo-600 rounded-full animate-pulse"></span>
                    Modern CMS Solution
                </div>
                
                <h1 class="text-6xl sm:text-7xl font-[900] tracking-tight leading-[0.9] text-gray-900">
                    Publish your <span class="text-indigo-600 italic">ideas</span> with speed.
                </h1>
                
                <p class="text-xl text-gray-500 font-medium max-w-md leading-relaxed">
                    A powerful Content Management System designed for creators, editors, and administrators. Seamless, fast, and elegant.
                </p>

                <div class="flex items-center gap-4 pt-4">
                    <a href="<?php echo e(route('register')); ?>" class="bg-indigo-600 text-white px-8 py-4 rounded-2xl font-black text-lg hover:bg-indigo-700 transition shadow-2xl shadow-indigo-200 hover:-translate-y-1 transform">
                        Create Account
                    </a>
                    <div class="text-left pl-4 border-l border-gray-200">
                        <span class="block font-black text-gray-900 italic">Module 1 - 5</span>
                        <span class="block text-xs text-gray-400 font-bold uppercase tracking-widest">Fully Implemented</span>
                    </div>
                </div>
            </div>

            <div class="relative hidden lg:block">
                <div class="absolute -top-20 -right-20 w-96 h-96 bg-indigo-100 rounded-full blur-3xl opacity-50"></div>
                <div class="bg-white p-4 rounded-[3rem] shadow-2xl border border-gray-100 relative z-10 rotate-3 transform hover:rotate-0 transition duration-700">
                    <div class="bg-gray-50 rounded-[2.5rem] p-8 border border-gray-100">
                        <div class="flex gap-2 mb-6">
                            <div class="w-3 h-3 rounded-full bg-red-400"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                            <div class="w-3 h-3 rounded-full bg-green-400"></div>
                        </div>
                        <div class="space-y-4">
                            <div class="h-4 w-3/4 bg-gray-200 rounded-full"></div>
                            <div class="h-4 w-full bg-gray-200 rounded-full"></div>
                            <div class="h-4 w-5/6 bg-gray-200 rounded-full"></div>
                            <div class="pt-6">
                                <div class="h-40 w-full bg-indigo-600 rounded-3xl shadow-lg shadow-indigo-100"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="border-t border-gray-100 py-10">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <p class="text-gray-400 text-xs font-bold uppercase tracking-[0.3em]">
                &copy; <?php echo e(date('Y')); ?> CMS Platform Project. All Rights Reserved.
            </p>
        </div>
    </footer>

</body>
</html><?php /**PATH C:\Users\Administrator\Desktop\laravel\Nacasabug_firstlaravel\cms-app\resources\views/welcome.blade.php ENDPATH**/ ?>