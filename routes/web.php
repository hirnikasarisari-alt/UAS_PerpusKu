<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BorrowingController;
use App\Models\Book;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard')->middleware('can:admin');

    Route::get('/anggota/dashboard', function () {
        return view('anggota.dashboard');
    })->name('anggota.dashboard')->middleware('can:anggota');

    // CRUD Buku khusus admin
    Route::middleware('can:admin')->group(function () {
    Route::resource('books', BookController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('borrowings', BorrowingController::class);
    });
Route::get('/anggota/katalog', function () {
    $books = Book::with(['category', 'publisher'])
        ->where('stok', '>', 0)
        ->latest()
        ->paginate(8);

    return view('anggota.katalog', compact('books'));
})->name('anggota.katalog')->middleware('can:anggota');


Route::middleware('can:anggota')->group(function () {

    Route::get('/anggota/peminjaman', [
        BorrowingController::class,
        'memberIndex'
    ])->name('anggota.peminjaman');

    Route::post('/anggota/pinjam/{book}', [
        BorrowingController::class,
        'memberStore'
    ])->name('anggota.pinjam');

});

});
