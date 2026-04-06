<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Client;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

// ─── Ruta raíz ───────────────────────────────────────────────────────────────
Route::get('/', fn() => redirect()->route('login'));

// ─── Autenticación ───────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',  [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ─── Panel Administrador ──────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    // Dashboard
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])
        ->name('dashboard');

    // Clientes
    Route::resource('clients', Admin\ClientController::class);

    // Proyectos (anidados bajo cliente)
    Route::resource('projects', Admin\ProjectController::class);

    // Documentos
    Route::resource('documents', Admin\DocumentController::class);
    Route::post('documents/{document}/send',   [Admin\DocumentController::class, 'sendToClient'])->name('documents.send');
    Route::get('documents/{document}/download',[Admin\DocumentController::class, 'download'])->name('documents.download');

    // Pagos
    Route::resource('payments', Admin\PaymentController::class);
    Route::post('payments/{payment}/confirm',  [Admin\PaymentController::class, 'confirm'])->name('payments.confirm');

    // Bitácora
    Route::get('activity',  [Admin\ActivityController::class, 'index'])->name('activity');
});

// ─── Portal del Cliente ───────────────────────────────────────────────────────
Route::middleware(['auth', 'role:client'])
    ->prefix('portal')
    ->name('client.')
    ->group(function () {

    // Dashboard del cliente
    Route::get('/dashboard', [Client\DashboardController::class, 'index'])
        ->name('dashboard');

    // Sus proyectos
    Route::get('/projects',       [Client\ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/{project}', [Client\ProjectController::class, 'show'])->name('projects.show');

    // Documentos — solo ver y aprobar/rechazar
    Route::get('/documents/{document}',         [Client\DocumentController::class, 'show'])->name('documents.show');
    Route::post('/documents/{document}/approve', [Client\DocumentController::class, 'approve'])->name('documents.approve');
    Route::post('/documents/{document}/reject',  [Client\DocumentController::class, 'reject'])->name('documents.reject');

    // Pagos — ver y subir comprobante
    Route::get('/payments',                     [Client\PaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments/{payment}/receipt',   [Client\PaymentController::class, 'uploadReceipt'])->name('payments.receipt');
});
