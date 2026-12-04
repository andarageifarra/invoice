<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DataLayananController;
use App\Http\Controllers\DataUserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
});

Route::get('invoice/{invoice}/pdf', [DataUserController::class, 'downloadSignedInvoice'])
    ->whereNumber('invoice')
    ->middleware('signed')
    ->name('invoice.signed-pdf');

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::redirect('/', '/data-user');

    Route::resource('data-layanan', DataLayananController::class)
        ->parameters(['data-layanan' => 'kode_layanan'])
        ->except(['show']);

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

    Route::post('data-user/generate-invoices', [DataUserController::class, 'bulkGenerateInvoices'])
        ->name('data-user.invoices.bulk-generate');

    Route::get('data-user/whatsapp-massal', [DataUserController::class, 'bulkWhatsapp'])
        ->name('data-user.whatsapp.bulk');

    Route::post('data-user/whatsapp-massal/send', [DataUserController::class, 'sendBulkWhatsapp'])
        ->name('data-user.whatsapp.bulk-send');

    Route::get('data-user/{id}/edit', [DataUserController::class, 'edit'])
        ->where('id', '.*')
        ->name('data-user.edit');

    Route::get('data-user/{id}/invoice', [DataUserController::class, 'invoices'])
        ->where('id', '.*')
        ->name('data-user.invoices');

    Route::post('data-user/{id}/invoice', [DataUserController::class, 'storeInvoice'])
        ->where('id', '.*')
        ->name('data-user.invoices.store');

    Route::patch('data-user/{id}/invoice/{periode}/payment', [DataUserController::class, 'updateInvoicePayment'])
        ->where('id', '.*')
        ->where('periode', '[0-9]{4}-[0-9]{2}')
        ->name('data-user.invoices.payment');

    Route::get('data-user/{id}/invoice/{periode}/preview', [DataUserController::class, 'previewInvoice'])
        ->where('id', '.*')
        ->where('periode', '[0-9]{4}-[0-9]{2}')
        ->name('data-user.invoices.preview');

    Route::get('data-user/{id}/invoice/{periode}/download', [DataUserController::class, 'downloadInvoice'])
        ->where('id', '.*')
        ->where('periode', '[0-9]{4}-[0-9]{2}')
        ->name('data-user.invoices.download');

    Route::post('data-user/{id}/invoice/{periode}/send-whatsapp', [DataUserController::class, 'sendInvoiceWhatsapp'])
        ->where('id', '.*')
        ->where('periode', '[0-9]{4}-[0-9]{2}')
        ->name('data-user.invoices.send-whatsapp');

    Route::put('data-user/{id}', [DataUserController::class, 'update'])
        ->where('id', '.*')
        ->name('data-user.update');

    Route::get('data-user/{id}', [DataUserController::class, 'show'])
        ->where('id', '.*')
        ->name('data-user.show');

    Route::delete('data-user/{id}', [DataUserController::class, 'destroy'])
        ->where('id', '.*')
        ->name('data-user.destroy');
});
