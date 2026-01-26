<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
// Hakim - Controller akses publik
use App\Http\Controllers\FrontendController;


// Hakim
// Homepage /artikel publik
Route::get('/', [FrontendController::class, 'index'])->name('frontend.index');

/*
|--------------------------------------------------------------------------
| Dashboard (hanya login + verified)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile (hanya login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Articles
|--------------------------------------------------------------------------
*/

// 🔓 Public (Reader / Guest)
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');

// Admin saja
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Kelola User
    Route::resource('users', AdminUserController::class)->only(['index', 'edit', 'destroy']);

    // Promote user (tambahan manual)
    Route::put('/users/{id}/promote', [AdminUserController::class, 'promote'])->name('users.promote');
});


// 🚨 Penting: route "create" HARUS sebelum "{article:slug}"
Route::middleware(['auth'])->group(function () {
    Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
    Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
    Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');
    // Preview Route (Dashboard Layout)
    Route::get('/articles/{article:slug}/preview', [ArticleController::class, 'preview'])->name('articles.preview');
});

// 🔓 Public show by slug (paling bawah supaya tidak tabrakan)
// 🔓 Public show by slug (paling bawah supaya tidak tabrakan)
Route::get('/articles/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');

// 💬 Komentar (Hanya Login)
Route::post('/articles/{article}/comments', [App\Http\Controllers\CommentController::class, 'store'])
    ->middleware(['auth', 'throttle:6,1'])
    ->name('comments.store');

/*
|--------------------------------------------------------------------------
| Categories (hanya login - role check di controller)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
});

require __DIR__.'/auth.php';



