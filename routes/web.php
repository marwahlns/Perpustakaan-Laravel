<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\HalamanAwalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Category\CategoryController;
use App\Http\Controllers\Book\BookController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Loan\LoanController;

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

Route::get('/', [HalamanAwalController::class, 'index'])->name('halaman.awal');

Route::group(['middleware' => 'guest'], function () {
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'registerPost'])->name('register');
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'loginPost'])->name('login');
});

Route::middleware(['auth', 'role:admin,librarian'])->group(function () {
    // Dashboard untuk Admin dan Librarian
    Route::get('/home', [DashboardController::class, 'dashboard'])->name('home');

    // Rute untuk pengelolaan Buku (Book)
    Route::get('/book', [BookController::class, 'index'])->name('book.index');
    Route::get('book/create', [BookController::class, 'create'])->name('book.create');
    Route::post('book', [BookController::class, 'store'])->name('book.store');
    Route::get('book/{id}/edit', [BookController::class, 'edit'])->name('book.edit');
    Route::put('book/{id}', [BookController::class, 'update'])->name('book.update');
    Route::delete('book/{id}', [BookController::class, 'destroy'])->name('book.destroy');

    // Rute untuk pengelolaan Kategori (Category)
    Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
    Route::get('category/create', [CategoryController::class, 'create'])->name('category.create');
    Route::post('category', [CategoryController::class, 'store'])->name('category.store');
    Route::get('category/{id}/edit', [CategoryController::class, 'edit'])->name('category.edit');
    Route::put('category/{id}', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('category/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');

    // Rute untuk pengelolaan Peminjaman (Loans)
    Route::post('/loans', [LoanController::class, 'store'])->name('loan.store');
    Route::post('/loan/{id}/return', [LoanController::class, 'return'])->name('loan.return');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/user', [UserController::class, 'index'])->name('user.index');
    Route::get('user/create', [UserController::class, 'create'])->name('user.create');
    Route::post('user', [UserController::class, 'store'])->name('user.store');
    Route::get('user/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('user/{id}', [UserController::class, 'update'])->name('user.update');
    Route::delete('user/{id}', [UserController::class, 'destroy'])->name('user.destroy');
});

Route::middleware(['auth', 'role:member'])->group(function () {
    Route::get('/member', [DashboardController::class, 'dashboard_member'])->name('member');
});

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
