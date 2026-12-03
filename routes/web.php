<?php

use App\Http\Controllers\DataUserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/data-user');

Route::resource('data-user', DataUserController::class)->only([
    'index',
    'create',
    'store',
]);

Route::get('data-user/export', [DataUserController::class, 'exportExcel'])
    ->name('data-user.export');

Route::get('data-user/import', [DataUserController::class, 'importForm'])
    ->name('data-user.import');

Route::post('data-user/import', [DataUserController::class, 'importExcel'])
    ->name('data-user.import.store');

Route::get('data-user/{id}/edit', [DataUserController::class, 'edit'])
    ->where('id', '.*')
    ->name('data-user.edit');

Route::get('data-user/{id}/invoice', [DataUserController::class, 'invoices'])
    ->where('id', '.*')
    ->name('data-user.invoices');

Route::post('data-user/{id}/invoice', [DataUserController::class, 'storeInvoice'])
    ->where('id', '.*')
    ->name('data-user.invoices.store');

Route::get('data-user/{id}/invoice/{periode}/preview', [DataUserController::class, 'previewInvoice'])
    ->where('id', '.*')
    ->where('periode', '[0-9]{4}-[0-9]{2}')
    ->name('data-user.invoices.preview');

Route::get('data-user/{id}/invoice/{periode}/download', [DataUserController::class, 'downloadInvoice'])
    ->where('id', '.*')
    ->where('periode', '[0-9]{4}-[0-9]{2}')
    ->name('data-user.invoices.download');

Route::put('data-user/{id}', [DataUserController::class, 'update'])
    ->where('id', '.*')
    ->name('data-user.update');

Route::get('data-user/{id}', [DataUserController::class, 'show'])
    ->where('id', '.*')
    ->name('data-user.show');

Route::delete('data-user/{id}', [DataUserController::class, 'destroy'])
    ->where('id', '.*')
    ->name('data-user.destroy');
