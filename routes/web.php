<?php

use App\Http\Controllers\Inventory\InventoryAdjustmentController;
use App\Http\Controllers\Inventory\StockCardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\Production\CuttingController;
use App\Http\Controllers\Production\SewingController;
use App\Http\Controllers\PurchaseInvoiceController;
use App\Http\Controllers\Purchasing\PurchaseReturnController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('templates')->name('purchasing.')->group(function () {

    Route::get('/create-bundle-group', function () {
        return view('templates.create_with_bundle_group');
    });
});

Route::resource('items', ItemController::class);

Route::prefix('purchasing')->name('purchasing.')->group(function () {
    Route::get('/returns', [PurchaseReturnController::class, 'index'])->name('returns.index');
    Route::get('/returns/create', [PurchaseReturnController::class, 'create'])->name('returns.create');
    Route::post('/returns', [PurchaseReturnController::class, 'store'])->name('returns.store');

    Route::post('/returns/{return}/post', [PurchaseReturnController::class, 'post'])->name('returns.post');
    Route::post('/returns/{return}/unpost', [PurchaseReturnController::class, 'unpost'])->name('returns.unpost');

    Route::delete('/returns/{return}', [PurchaseReturnController::class, 'destroy'])->name('returns.destroy');
});

Route::resource('purchasing', PurchaseInvoiceController::class);
// routes/web.php
Route::get('/purchasing/{purchasing}/receive', [\App\Http\Controllers\PurchaseInvoiceController::class, 'form'])
    ->name('purchasing.receive.form');

Route::post('/purchasing/{purchasing}/receive', [\App\Http\Controllers\PurchaseInvoiceController::class, 'submit'])
    ->name('purchasing.receive.submit');

Route::post('/purchasing/{purchasing}/paid', [\App\Http\Controllers\PurchaseInvoiceController::class, 'markAsPaid'])
    ->name('purchasing.paid');

Route::post('/purchasing/{purchasing}/post', [PurchaseInvoiceController::class, 'post'])->name('purchasing.post');

Route::post('/purchasing/{purchasing}/post', [PurchaseInvoiceController::class, 'post'])->name('purchasing.post');
Route::post('/purchasing/{purchasing}/unpost', [PurchaseInvoiceController::class, 'unpost'])->name('purchasing.unpost');

Route::get('/inventory/mutations', [\App\Http\Controllers\MutationController::class, 'index'])
    ->name('inventory.mutations.index');

Route::get('/inventory/items', [StockCardController::class, 'items'])->name('inventory.items');
Route::get('/inventory/items/chunk', [StockCardController::class, 'itemsChunk'])->name('inventory.items.chunk');

Route::get('/inventory/stock-card/{item}', [StockCardController::class, 'show'])
    ->name('inventory.stock.card');

Route::prefix('inventory')->name('inventory.')->group(function () {
    Route::get('/adjustments', [InventoryAdjustmentController::class, 'index'])
        ->name('adjustments.index');
    Route::get('/adjustments/create', [InventoryAdjustmentController::class, 'create'])
        ->name('adjustments.create');
    Route::post('/adjustments', [InventoryAdjustmentController::class, 'store'])
        ->name('adjustments.store');

    Route::post('/adjustments/{adj}/post', [InventoryAdjustmentController::class, 'post'])
        ->name('adjustments.post');
    Route::post('/adjustments/{adj}/unpost', [InventoryAdjustmentController::class, 'unpost'])
        ->name('adjustments.unpost');

    Route::delete('/adjustments/{adj}', [InventoryAdjustmentController::class, 'destroy'])
        ->name('adjustments.destroy');
});

Route::get('/api/supplier-price', [\App\Http\Controllers\Api\SupplierPriceController::class, 'latest']);

Route::prefix('production')->group(function () {
    Route::resource('cutting', CuttingController::class)
        ->parameters(['cutting' => 'cutting']); // binding by code (model pk = code)
    Route::patch('cutting/{cutting}/status', [CuttingController::class, 'updateStatus'])
        ->name('cutting.updateStatus');
});

// routes/web.php
Route::prefix('production')->group(function () {
    // ... cutting routes kamu ...
    Route::get('/payroll', [\App\Http\Controllers\Production\PayrollController::class, 'index'])->name('payroll.index');
    Route::get('/payroll/create', [\App\Http\Controllers\Production\PayrollController::class, 'create'])->name('payroll.create');
    Route::post('/payroll/preview', [\App\Http\Controllers\Production\PayrollController::class, 'preview'])->name('payroll.preview');
    Route::post('/payroll', [\App\Http\Controllers\Production\PayrollController::class, 'store'])->name('payroll.store');
    Route::get('/payroll/{payroll}', [\App\Http\Controllers\Production\PayrollController::class, 'show'])->name('payroll.show');
    Route::post('/payroll/{payroll}/post', [\App\Http\Controllers\Production\PayrollController::class, 'post'])->name('payroll.post');
    Route::post('/payroll/{payroll}/unpost', [\App\Http\Controllers\Production\PayrollController::class, 'unpost'])->name('payroll.unpost');
});

Route::prefix('production/cutting')->name('cutting.')->group(function () {
    Route::get('/', [CuttingController::class, 'index'])->name('index');
    Route::get('/create', [CuttingController::class, 'create'])->name('create');
    Route::post('/', [CuttingController::class, 'store'])->name('store');

    Route::get('/{cutting}', [CuttingController::class, 'show'])->name('show');
    Route::get('/{cutting}/preview', [CuttingController::class, 'preview'])->name('preview');
    Route::post('/{cutting}/preview', [CuttingController::class, 'previewSubmit'])->name('preview.submit');
    Route::put('/{cutting}/status', [CuttingController::class, 'updateStatus'])->name('updateStatus');
    // atau PATCH sesuai selera:
    // Route::patch('/{cutting}/status', [CuttingController::class,'updateStatus'])->name('updateStatus');
});

// routes/web.php
Route::get('/inventory/lots', [\App\Http\Controllers\Inventory\LotStockController::class, 'index'])
    ->name('inventory.lots.index');

Route::prefix('inventory')->name('inventory.')->group(function () {
    Route::get('/items', [StockCardController::class, 'items'])->name('items');
    Route::get('/items/chunk', [StockCardController::class, 'itemsChunk'])->name('items.chunk');
    // kartu stok per item kamu sudah punya di route lain:
    Route::get('/stock-card/{item}', [StockCardController::class, 'show'])->name('stock.card');
});

// routes/web.php
Route::prefix('production/sewing')->name('production.sewing.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Production\SewingController::class, 'index'])->name('index');

    // Create transfer (alurnya mirip Cutting Baru: pick bundle → form)
    Route::get('/transfer/create', [\App\Http\Controllers\Production\SewingController::class, 'create'])->name('transfer.create');
    Route::post('/transfer', [\App\Http\Controllers\Production\SewingController::class, 'store'])->name('transfer.store');

    // preview (butuh {code})
    Route::get('/transfer/{code}/preview', [SewingController::class, 'preview'])->name('preview');
    Route::post('/transfer/{code}/preview', [SewingController::class, 'previewSubmit'])->name('preview.submit');

    // status
    Route::post('/transfer/{code}/receive', [SewingController::class, 'receive'])->name('transfer.receive');
    Route::post('/transfer/{code}/done', [SewingController::class, 'done'])->name('transfer.done');

    // Optional: terima & selesai (ubah status)
    Route::post('/transfer/{code}/receive', [SewingController::class, 'receive'])->name('transfer.receive');
    Route::post('/transfer/{code}/done', [SewingController::class, 'done'])->name('transfer.done');

    // Daftar transfer
    Route::get('/transfer', [SewingController::class, 'transfers'])->name('transfer.index');
});

// Route::prefix('production/sewing')
//     ->name('production.sewing.')
//     ->group(function () {
//         // List
//         Route::get('transfer', [SewingTransferController::class, 'index'])
//             ->name('transfer.index');

//         // ✅ Form create (serah terima)
//         Route::get('transfer/create', [SewingTransferController::class, 'create'])
//             ->name('transfer.create');

//         // Store
//         Route::post('transfer', [SewingTransferController::class, 'store'])
//             ->name('transfer.store');

//         // Update status
//         Route::patch('transfer/{transfer:code}/status', [SewingTransferController::class, 'updateStatus'])
//             ->name('transfer.status');
//     });

// Route::resource('lots', LotController::class);
// Route::resource('cuttings', CuttingController::class);
