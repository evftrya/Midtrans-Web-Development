<?php

// use App\Http\Controllers\Controller;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

// Route::get('/tes',[TransaksiController::class,'snap_midtrans']);
// Route::post('/',[TransaksiController::class,'snap_midtrans']);

Route::get('/', function () {
    return redirect('/transactions');
});

Route::group(['prefix' => 'transactions', 'as' => 'transactions.'], function () {
    Route::get('/payment-done', [TransaksiController::class, 'payment_done'])->name('payment-done');
});
Route::resource('transactions', TransaksiController::class);
// Route::get('/validation', function () {
//     return view('validation.index');
// });
