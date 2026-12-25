<?php

use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

Route::post('/wallets/transfer', [WalletController::class, 'transfer']);
Route::post('/wallets/{wallet}/topup', [WalletController::class, 'topup']);
Route::post('/wallets/{wallet}/pay', [WalletController::class, 'pay']);
Route::post('/wallets/{wallet}/refund', [WalletController::class, 'refund']);
