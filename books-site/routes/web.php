<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::match(['get', 'post'], '/', BookController::class)->name('books');
