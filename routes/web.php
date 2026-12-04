<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ManualAuthController;
use App\Http\Controllers\WorkController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\AdminUserController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('works.index');
    }
    return redirect()->route('register');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('guest')->group(function () {
    Route::get('/manual/register', [ManualAuthController::class, 'showRegister'])->name('manual.register');
    Route::post('/manual/register', [ManualAuthController::class, 'register']);
    Route::get('/manual/login', [ManualAuthController::class, 'showLogin'])->name('manual.login');
    Route::post('/manual/login', [ManualAuthController::class, 'login']);
});

Route::post('/manual/logout', [ManualAuthController::class, 'logout'])->middleware('auth')->name('manual.logout');

// Публичный просмотр каталога
Route::get('/works', [WorkController::class, 'index'])->name('works.index');

// Действия, доступные только авторизованным пользователям
Route::middleware('auth')->group(function () {
    Route::get('/works/create', [WorkController::class, 'create'])->name('works.create');
    Route::post('/works', [WorkController::class, 'store'])->name('works.store');
    Route::get('/works/{work}/edit', [WorkController::class, 'edit'])->name('works.edit');
    Route::put('/works/{work}', [WorkController::class, 'update'])->name('works.update');
    Route::post('/works/{work}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::patch('/admin/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('admin.users.updateRole');
    Route::delete('/works/{work}', [WorkController::class, 'destroy'])->name('works.destroy');
});

// Чтение конкретного произведения (идет после /works/create, чтобы не перехватывать его)
Route::get('/works/{work}', [WorkController::class, 'show'])->name('works.show');

require __DIR__.'/auth.php';
