<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\CategoryController;
use App\Http\Controllers\Frontend\PostController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/category/{id}', [CategoryController::class, 'show'])->where('id', '[0-9]+')
    ->name('category.show');
Route::get('/post/{id}', [PostController::class, 'show'])->where('id', '[0-9]+')
    ->name('post.show');


Route::post('/post/{id}/like', [PostController::class, 'toggleLike'])->where('id', '[0-9]+')
    ->name('post.like')->middleware('auth');




Route::get('/profile', function () {
    return view('user');
})->name('profile');


require __DIR__ . '/auth.php';
