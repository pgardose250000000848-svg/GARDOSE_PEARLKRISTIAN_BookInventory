<?php
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;
Route::get('/', function () {
return redirect()->route('books.index');
});
Route::get('/books/trashed', [BookController::class, 'trashed'])->name('books.trashed');
Route::patch('/books/{id}/restore', [BookController::class, 'restore'])->name('books.restore');
Route::delete('/books/{id}/force', [BookController::class, 'forceDelete'])->name('books.forceDelete');
Route::resource('books', BookController::class);