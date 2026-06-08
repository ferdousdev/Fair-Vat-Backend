<?php

use App\Http\Controllers\Api\Admin\MushokController;
use App\Http\Controllers\Api\Admin\SalesController;
use App\Http\Controllers\Api\Admin\TransferController;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Application;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return "Mahadi";
    // return false;
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        '  ' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('transfer', [TransferController::class, 'searchTransfer'])->name('transfer.search');
Route::get('chak_kha', [MushokController::class, 'chakKha'])->name('mushok.chak.kha');
Route::post('chak_kha', [MushokController::class, 'chakKhaSearch'])->name('mushok.chak.kha.search');

Route::post('transfer/search', [TransferController::class, 'printTransfer'])->name('transfer.print');
Route::get('mushok/search', [MushokController::class, 'productSixTwo'])->name('mushok.search');
Route::post('mushok/search', [MushokController::class, 'productSixTwoPrint'])->name('mushok.print');

Route::get('/admin', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('test', function () {
    return "Mahadi";
});

// Test database connection
// Route::get('sales/invoice/show/{id}', [SalesController::class, 'sapInvoice'])->name('sales.show');
Route::get('sales/invoice/show/{id}', [SalesController::class, 'posInvoice'])->name('pos.invoice.show');

// Show POS Invoice
// Route::get('pos/invoice/show/{id}', [SalesController::class, 'posInvoice'])->name('pos.invoice.show');



require __DIR__ . '/auth.php';

// Route::resource('payments', PaymentController::class);
