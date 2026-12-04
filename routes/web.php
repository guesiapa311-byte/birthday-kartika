
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BirthdayController;

// LOGIN
Route::get('/', [BirthdayController::class, 'login'])
    ->name('login');

Route::post('/login', [BirthdayController::class, 'authenticate'])
    ->name('login.submit');

Route::post('/logout', [BirthdayController::class, 'logout'])
    ->name('logout');

// HALAMAN YANG MEMERLUKAN LOGIN
Route::middleware(['birthday.guest'])->group(function () {

    Route::get('/home', [BirthdayController::class, 'home'])
        ->name('home');

    Route::get('/ucapan', [BirthdayController::class, 'wishes'])
        ->name('wishes');

    Route::get('/kenangan', [BirthdayController::class, 'memories'])
        ->name('memories');

    Route::get('/surat', [BirthdayController::class, 'letter'])
        ->name('letter');

    Route::get('/kejutan', [BirthdayController::class, 'surprise'])
        ->name('surprise');

    Route::get('/make-a-wish', [BirthdayController::class, 'wish'])
        ->name('wish');

});
