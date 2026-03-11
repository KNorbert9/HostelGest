<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Rooms\RoomController;
use App\Http\Controllers\Rooms\RoomTypeController;
use App\Http\Controllers\Reservations\ReservationController;
use App\Http\Controllers\Clients\ClientController;
use App\Http\Controllers\Billing\InvoiceController;
use App\Http\Controllers\Restaurant\OrderController;
use App\Http\Controllers\Restaurant\MenuController;
use App\Http\Controllers\Staff\EmployeeController;
use App\Http\Controllers\Staff\ScheduleController;
use App\Http\Controllers\Staff\LeaveRequestController;
use App\Http\Controllers\Stock\StockController;
use App\Http\Controllers\Reports\ReportController;
use App\Http\Controllers\Settings\SettingController;
use Illuminate\Support\Facades\Route;

// ── Auth ──────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ── Protected ─────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'user.active'])->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Inscription (admin uniquement)
    Route::middleware('role:admin')->group(function () {
        Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [AuthController::class, 'register']);
    });

    // Profile
    Route::get('/profile',           [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile',           [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password',  [AuthController::class, 'updatePassword'])->name('profile.password');

    // Notifications
    Route::get('/notifications/mark-all', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.markAll');

    // ── Rooms ────────────────────────────────────────────────────────────────
    Route::resource('rooms', RoomController::class);
    Route::patch('/rooms/{room}/status', [RoomController::class, 'updateStatus'])->name('rooms.status');

    // Room types (must come before 'rooms' resource to avoid {room} catching 'types')
    Route::resource('room-types', RoomTypeController::class)->names([
        'index'   => 'room-types.index',
        'create'  => 'room-types.create',
        'store'   => 'room-types.store',
        'show'    => 'room-types.show',
        'edit'    => 'room-types.edit',
        'update'  => 'room-types.update',
        'destroy' => 'room-types.destroy',
    ]);

    // ── Reservations ─────────────────────────────────────────────────────────
    Route::resource('reservations', ReservationController::class);
    Route::patch('/reservations/{reservation}/checkin',  [ReservationController::class, 'checkIn'])->name('reservations.checkin');
    Route::get('/reservations/{reservation}/checkout',   [ReservationController::class, 'checkOut'])->name('reservations.checkout');
    Route::patch('/reservations/{reservation}/cancel',   [ReservationController::class, 'cancel'])->name('reservations.cancel');

    // ── Clients ───────────────────────────────────────────────────────────────
    Route::resource('clients', ClientController::class);

    // ── Invoices ──────────────────────────────────────────────────────────────
    Route::resource('invoices', InvoiceController::class)->only(['index', 'show', 'destroy']);
    Route::get('/invoices/{invoice}/pdf',      [InvoiceController::class, 'pdf'])->name('invoices.pdf');
    Route::post('/invoices/{invoice}/payment', [InvoiceController::class, 'addPayment'])->name('invoices.payment');

    // ── Restaurant ────────────────────────────────────────────────────────────
    Route::prefix('restaurant')->name('restaurant.')->group(function () {
        Route::resource('orders', OrderController::class)->except(['edit', 'update']);
        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
        Route::resource('menu', MenuController::class);
    });

    // ── Staff ─────────────────────────────────────────────────────────────────
    Route::prefix('staff')->name('staff.')->group(function () {
        Route::resource('employees', EmployeeController::class);
        Route::resource('schedules', ScheduleController::class)->only(['index', 'store', 'destroy']);
        Route::resource('leaves', LeaveRequestController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
        Route::patch('/leaves/{leave}/approve', [LeaveRequestController::class, 'approve'])->name('leaves.approve');
        Route::patch('/leaves/{leave}/reject',  [LeaveRequestController::class, 'reject'])->name('leaves.reject');
    });

    // ── Stock ─────────────────────────────────────────────────────────────────
    // Important: static routes BEFORE resource to avoid {stock}='alerts' collision
    Route::get('/stock/alerts',              [StockController::class, 'alerts'])->name('stock.alerts');
    Route::post('/stock/{stock}/movement',   [StockController::class, 'addMovement'])->name('stock.movement');
    Route::resource('stock', StockController::class);

    // ── Reports ───────────────────────────────────────────────────────────────
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/',          [ReportController::class, 'index'])->name('index');
        Route::get('/occupancy', [ReportController::class, 'occupancy'])->name('occupancy');
        Route::get('/revenue',   [ReportController::class, 'revenue'])->name('revenue');
        Route::get('/stock',     [ReportController::class, 'stock'])->name('stock');
    });

    // ── Settings ──────────────────────────────────────────────────────────────
    Route::get('/settings',  [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings',  [SettingController::class, 'update'])->name('settings.update');

});
