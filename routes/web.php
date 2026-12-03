<?php

use App\Http\Controllers\DataUserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/data-user');

Route::resource('data-user', DataUserController::class)->only([
    'index',
    'create',
    'store',
]);
