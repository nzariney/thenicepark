<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DestinationAdminController;
use App\Http\Controllers\Admin\ETicketAdminController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\Admin\PaymentAdminController;
use App\Http\Controllers\Admin\SchoolBookingAdminController;
use App\Http\Controllers\Admin\SchoolPackageAdminController;
use App\Http\Controllers\Admin\TicketAdminController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\Admin\VoucherAdminController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SchoolPackageController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('/about', 'pages.about')->name('about');
Route::view('/info', 'pages.info')->name('info');
Route::view('/gallery', 'gallery.index')->name('gallery.index');
Route::view('/faq', 'pages.faq')->name('faq');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Destinations
Route::resource('destinations', DestinationController::class)->only(['index', 'show']);

// Tickets & School Packages
Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
Route::get('/school-packages', [SchoolPackageController::class, 'index'])->name('school-packages.index');
Route::get('/school-packages/{package}', [SchoolPackageController::class, 'show'])->name('school-packages.show');

// Authenticated visitor routes
Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', function () {
        $orders = Auth::user()
            ->orders()
            ->with(['items.ticket', 'items.schoolPackage', 'payment', 'eTicket'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('orders'));
    })->name('dashboard');

    Route::get('/checkout/{ticket}', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::post('/school-packages/{package}/apply', [SchoolPackageController::class, 'apply'])->name('school-packages.apply');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/sync-status', [OrderController::class, 'syncStatus'])->name('orders.sync');
    Route::view('/order/success', 'orders.success')->name('order.success');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Midtrans Webhook (CSRF-exempt in bootstrap/app.php)
Route::post('/midtrans/webhook', [MidtransWebhookController::class, 'handle'])->name('midtrans.webhook');

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'is_admin'])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/finance', [FinanceController::class, 'index'])->name('finance.index');
    Route::get('/finance/export', [FinanceController::class, 'export'])->name('finance.export');

    Route::resource('tickets', TicketAdminController::class);
    Route::resource('destinations', DestinationAdminController::class);
    Route::resource('school-packages', SchoolPackageAdminController::class);
    Route::resource('vouchers', VoucherAdminController::class);
    Route::resource('orders', OrderAdminController::class)->only(['index', 'show', 'edit', 'update', 'destroy']);
    Route::get('payments', [PaymentAdminController::class, 'index'])->name('payments.index');
    Route::get('school-bookings', [SchoolBookingAdminController::class, 'index'])->name('school-bookings.index');
    Route::get('users', [UserAdminController::class, 'index'])->name('users.index');
    Route::post('e-tickets/validate-token', [ETicketAdminController::class, 'validateToken'])->name('e-tickets.validate-token');
    Route::resource('e-tickets', ETicketAdminController::class)->only(['index', 'show', 'destroy']);
    Route::post('e-tickets/{e_ticket}/check-in', [ETicketAdminController::class, 'checkIn'])->name('e-tickets.check-in');
});

require __DIR__.'/auth.php';
