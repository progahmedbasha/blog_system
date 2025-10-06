<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\BookController;


Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::get('dashboard', function () {
    return view('dashboard.admin.home');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::prefix('admin')->middleware(['auth'])->group(function () {
    // المقالات
    Route::resource('articles', ArticleController::class);
    Route::resource('pages', PageController::class);
    Route::resource('books', BookController::class);

    // لو عايز رفع الصور للـ CKEditor
    Route::post('ckeditor/upload', [App\Http\Controllers\Admin\CKEditorController::class, 'upload'])
        ->name('ckeditor.upload');
});
require __DIR__.'/auth.php';
