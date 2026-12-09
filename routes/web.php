<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataUserController;
use App\Http\Controllers\PengajuanController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::redirect('/', '/dashboard');

    Route::resource('data-user', DataUserController::class)->only([
        'index',
        'create',
        'store',
    ]);

    Route::get('invoices', [DataUserController::class, 'allInvoices'])
        ->name('invoices.index');

    Route::get('pengajuan', [PengajuanController::class, 'index'])
        ->name('pengajuan.index');
    Route::get('pengajuan/riwayat', [PengajuanController::class, 'history'])
        ->name('pengajuan.history');
    Route::post('pengajuan/documents', [PengajuanController::class, 'storeDocument'])
        ->name('pengajuan.documents.store');
    Route::get('pengajuan/documents/{pengajuanDokumen}', [PengajuanController::class, 'showDocument'])
        ->whereNumber('pengajuanDokumen')
        ->name('pengajuan.documents.show');
    Route::post('pengajuan/documents/{pengajuanDokumen}/items', [PengajuanController::class, 'store'])
        ->whereNumber('pengajuanDokumen')
        ->name('pengajuan.documents.items.store');
    Route::post('pengajuan/documents/{pengajuanDokumen}/generate', [PengajuanController::class, 'generate'])
        ->whereNumber('pengajuanDokumen')
        ->name('pengajuan.documents.generate');
    Route::patch('pengajuan/items/{pengajuan}', [PengajuanController::class, 'update'])
        ->whereNumber('pengajuan')
        ->name('pengajuan.update');
    Route::delete('pengajuan/items/{pengajuan}', [PengajuanController::class, 'destroy'])
        ->whereNumber('pengajuan')
        ->name('pengajuan.destroy');
    Route::get('pengajuan/pdf/preview', [PengajuanController::class, 'previewPdf'])
        ->name('pengajuan.pdf.preview');
    Route::get('pengajuan/pdf/download', [PengajuanController::class, 'downloadPdf'])
        ->name('pengajuan.pdf.download');

    Route::get('data-user/export', [DataUserController::class, 'exportExcel'])
        ->name('data-user.export');

    Route::get('data-user/import', [DataUserController::class, 'importForm'])
        ->name('data-user.import');

    Route::post('data-user/import', [DataUserController::class, 'importExcel'])
        ->name('data-user.import.store');

    Route::put('data-user/application-date', [DataUserController::class, 'updateApplicationDate'])
        ->name('data-user.application-date.update');
    Route::delete('data-user/application-date', [DataUserController::class, 'resetApplicationDate'])
        ->name('data-user.application-date.reset');

    Route::post('data-user/generate-invoices', [DataUserController::class, 'bulkGenerateInvoices'])
        ->name('data-user.invoices.bulk-generate');
    Route::post('data-user/settle-invoices', [DataUserController::class, 'bulkSettleInvoices'])
        ->name('data-user.invoices.bulk-settle');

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
