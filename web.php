<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\AdminController;
use App\Models\Content;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

// 1. Home Logic (Landing Page)
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
});

// 2. Auth Routes (For Guests)
Route::middleware('guest')->group(function () {
    Route::get('/register', function () { return view('auth.register'); })->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', function () { return view('auth.login'); })->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// 3. Protected Routes (For Logged In Users)
Route::middleware('auth')->group(function () {
    
    // DASHBOARD
    Route::get('/dashboard', function (Request $request) {
        $search = $request->query('search');
        $categoryFilter = $request->query('category');

        $query = Content::with(['category', 'user', 'comments']);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('body', 'like', "%{$search}%");
            });
        }

        if ($categoryFilter) {
            $query->where('category_id', $categoryFilter);
        }

        return view('dashboard', [
            'contents' => $query->latest()->get(),
            'categories' => Category::orderBy('name', 'asc')->get(),
            'totalCount' => Content::count()
        ]);
    })->name('dashboard');

    // MODULE 2: Admin User Management
    Route::get('/admin/users', [AdminController::class, 'index'])->name('admin.users.index');
    Route::patch('/admin/users/{id}', [AdminController::class, 'updateRole'])->name('admin.users.update');
    Route::delete('/admin/users/{id}', [AdminController::class, 'destroy'])->name('admin.users.destroy');

    // MODULE 3 & 4: Content & Media
    Route::post('/content', [ContentController::class, 'store'])->name('content.store');
    Route::get('/content/{id}', [ContentController::class, 'show'])->name('content.show');
    Route::get('/content/{id}/edit', [ContentController::class, 'edit'])->name('content.edit');
    Route::put('/content/{id}', [ContentController::class, 'update'])->name('content.update');
    Route::delete('/content/{id}', [ContentController::class, 'destroy'])->name('content.destroy');

    // MODULE 5: Comment Management
    Route::post('/comment', [CommentController::class, 'store'])->name('comment.store');
    Route::delete('/comment/{id}', [CommentController::class, 'destroy'])->name('comment.destroy');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});