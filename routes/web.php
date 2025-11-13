<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Insecure\PostController as InsecurePostController;
use App\Http\Controllers\Secure\PostController as SecurePostController;
use App\Http\Controllers\Insecure\CommentController as InsecureCommentController;
use App\Http\Controllers\Secure\CommentController as SecureCommentController;

// Home redirect to insecure for demo
Route::get('/', fn() => redirect('/insecure'));

// Auth
Route::get('register', [RegisterController::class,'show'])->name('register.show');
Route::post('register', [RegisterController::class,'register'])->name('register');
Route::get('login', [LoginController::class,'show'])->name('login.show');
Route::post('login', [LoginController::class,'login'])->name('login');
Route::post('logout', [LoginController::class,'logout'])->name('logout');

// Admin
Route::get('admin', [AdminController::class,'index'])->name('admin')->middleware('web');

// Insecure app namespace
Route::prefix('insecure')->group(function(){
    Route::get('/', [InsecurePostController::class,'index']);
    Route::get('post/{id}', [InsecurePostController::class,'show']);
    Route::post('post/create', [InsecurePostController::class,'create']);
    Route::post('post/{id}/comment', [InsecureCommentController::class,'create']);
    Route::post('post/{id}/like', [InsecurePostController::class,'like']);
    Route::post('post/{id}/delete', [InsecurePostController::class,'delete']);
});

// Secure app namespace
Route::prefix('secure')->group(function(){
    Route::get('/', [SecurePostController::class,'index']);
    Route::get('post/{id}', [SecurePostController::class,'show']);
    Route::post('post/create', [SecurePostController::class,'create']);
    Route::post('post/{id}/comment', [SecureCommentController::class,'create']);
    Route::post('post/{id}/like', [SecurePostController::class,'like']);
    Route::post('post/{id}/delete', [SecurePostController::class,'delete']);
});
