<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\BroadcastController;
use App\Http\Controllers\BroadcastScheduleController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CoreAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FulfillmentController;
use App\Http\Controllers\InstallmentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportingController;
use App\Http\Controllers\TvChannelController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 1. Dashboard
Route::get('/dashboard', DashboardController::class)->name('dashboard');

// Password Akun
Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

// 2. Master Data (Vendor, Produk, Channel TV, Kategori)
Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
Route::resource('products', ProductController::class)->only(['index', 'store', 'update', 'destroy']);
Route::resource('tv-channels', TvChannelController::class)->only(['index', 'store', 'update', 'destroy']);

// 3. Schedule (Broadcast Calendar TV)
Route::resource('broadcast-schedules', BroadcastScheduleController::class)->only(['index', 'store', 'update', 'destroy']);

// 4. Order
Route::get('/orders', [OrderController::class, 'create'])->name('orders.create');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
Route::post('/orders/{order}/paid', [OrderController::class, 'markPaid'])->name('orders.paid');

// 5. Sales (Kalender & Grafik Tren)
Route::get('/modules/sales', fn () => view('modules.placeholder', ['module' => 'sales']))->name('modules.sales.index');

// 6. Warehouse (Stock Barang, Stock Opname, Stock Movement)
Route::get('/modules/warehouse', [FulfillmentController::class, 'index'])->name('modules.warehouse.index');
Route::post('/modules/warehouse', [FulfillmentController::class, 'store'])->name('modules.warehouse.store');

// 7. Finance (Settlement Issued/Paid & Pembayaran Vendor/Channel/Pengembang)
Route::get('/modules/finance', [InstallmentController::class, 'index'])->name('modules.finance.index');
Route::post('/modules/finance', [InstallmentController::class, 'store'])->name('modules.finance.store');

// 8. Report (Excel)
Route::get('/modules/report-excel', [ReportingController::class, 'index'])->name('modules.report-excel.index');

// 9. Administration (User, Role & UserRole, Audit Log)
Route::prefix('modules/administration')->middleware(function ($request, $next) {
    if (! auth()->user()->hasRole('admin')) {
        abort(403, 'Hanya Admin yang dapat mengakses modul Administration.');
    }
    return $next($request);
})->group(function () {
    Route::get('', [CoreAuthController::class, 'index'])->name('modules.administration.index');
    Route::post('/users', [CoreAuthController::class, 'storeUser'])->name('modules.administration.users.store');
    Route::put('/users/{user}/roles', [CoreAuthController::class, 'updateUserRoles'])->name('modules.administration.users.roles.update');
    Route::post('/roles', [CoreAuthController::class, 'storeRole'])->name('modules.administration.roles.store');
    Route::put('/roles/{role}/permissions', [CoreAuthController::class, 'updatePermissions'])->name('modules.administration.permissions.update');
});

// Rute modul lama yang tetap dipertahankan agar kompatibel
Route::get('/modules/installment', [InstallmentController::class, 'index'])->name('modules.installment.index');
Route::post('/modules/installment', [InstallmentController::class, 'store'])->name('modules.installment.store');

Route::get('/modules/fulfillment', [FulfillmentController::class, 'index'])->name('modules.fulfillment.index');
Route::post('/modules/fulfillment', [FulfillmentController::class, 'store'])->name('modules.fulfillment.store');

Route::get('/modules/reporting', [ReportingController::class, 'index'])->name('modules.reporting.index');

Route::get('/modules/core-auth', [CoreAuthController::class, 'index'])->name('modules.core-auth.index');

Route::get('/modules/catalog', [CatalogController::class, 'index'])->name('modules.catalog.index');
Route::post('/modules/catalog', [CatalogController::class, 'store'])->name('modules.catalog.store');

Route::get('/modules/broadcast', [BroadcastController::class, 'index'])->name('modules.broadcast.index');
Route::post('/modules/broadcast', [BroadcastController::class, 'store'])->name('modules.broadcast.store');
});
