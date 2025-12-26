<?php

use App\Http\Controllers\LaporanController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {

    if (
        $request->email === 'admin@dompetku.com' &&
        $request->password === 'admin'
    ) {
        session(['is_logged_in' => true]);
        return redirect('/');
    }

    return back()->with('error', 'Email atau password salah!');
});

Route::middleware('ceklogin')->group(function () {

    Route::get('/', [TransaksiController::class, 'index']);

    Route::get('/transaksi/create', [TransaksiController::class, 'create']);
    Route::post('/transaksi', [TransaksiController::class, 'store']);

    Route::get('/transaksi/{id}/edit', [TransaksiController::class, 'edit']);
    Route::put('/transaksi/{id}', [TransaksiController::class, 'update']);
    Route::delete('/transaksi/{id}', [TransaksiController::class, 'destroy']);

    Route::get('/laporan', [LaporanController::class, 'index']);
});


