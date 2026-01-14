<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PdfController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/transactions/{transaction}/pdf', [PdfController::class, 'show'])->name('transactions.pdf');

Route::get('/print-struk/{id}', [\App\Http\Controllers\PrintController::class, 'printStruk'])
    ->name('print-struk');
