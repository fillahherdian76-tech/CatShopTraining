
<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WelcomeController::class, 'index'])->name('home');

Route::prefix('category')->name('category.')->controller(CategoryController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/tambah', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::get('/{id_categories}/edit', 'edit')->name('edit');
    Route::put('/{id_categories}', 'update')->name('update');
    Route::get('/{id_categories}/hapus', 'delete')->name('delete');
    Route::delete('/{id_categories}', 'destroy')->name('destroy');
});

Route::post('/order', [WelcomeController::class, 'createTransaction'])->name('transaction');
Route::get('/transaction', [TransactionController::class, 'index'])->name('transaction.index');
Route::get('/transaction/cetak', [TransactionController::class, 'cetak'])->name('transaction.print');
