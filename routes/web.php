<?php

use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\VisitController;
use App\Models\Property;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

Route::get('/', function (): View {
    $featuredProperties = Property::query()
        ->with('owner:id,name')
        ->where('status', 'available')
        ->latest()
        ->take(6)
        ->get();

    return view('welcome', compact('featuredProperties'));
})->name('home');

Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
Route::get('/properties/map', [PropertyController::class, 'map'])->name('properties.map');
Route::get('/properties/create', [PropertyController::class, 'create'])
    ->middleware('auth')
    ->name('properties.create');
Route::get('/properties/{property}', [PropertyController::class, 'show'])->name('properties.show');

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'redirect'])->name('dashboard');

    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->middleware('role:admin')->name('admin.dashboard');
    Route::get('/owner/dashboard', [DashboardController::class, 'owner'])
        ->middleware('role:owner')->name('owner.dashboard');
    Route::get('/client/dashboard', [DashboardController::class, 'client'])
        ->middleware('role:client')->name('client.dashboard');

    Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');
    Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])->name('properties.edit');
    Route::put('/properties/{property}', [PropertyController::class, 'update'])->name('properties.update');
    Route::patch('/properties/{property}', [PropertyController::class, 'update']);
    Route::delete('/properties/{property}', [PropertyController::class, 'destroy'])->name('properties.destroy');

    Route::get('/visits', [VisitController::class, 'index'])->name('visits.index');
    Route::post('/visits', [VisitController::class, 'store'])->name('visits.store');
    Route::patch('/visits/{visit}/cancel', [VisitController::class, 'cancel'])->name('visits.cancel');
    Route::patch('/visits/{visit}/accept', [VisitController::class, 'accept'])->name('visits.accept');
    Route::patch('/visits/{visit}/reject', [VisitController::class, 'reject'])->name('visits.reject');
    Route::patch('/visits/{visit}/complete', [VisitController::class, 'complete'])->name('visits.complete');
    Route::get('/contracts', [ContractController::class, 'index'])->name('contracts.index');
    Route::get('/contracts/create', [ContractController::class, 'create'])->name('contracts.create');
    Route::post('/contracts', [ContractController::class, 'store'])->name('contracts.store');
    Route::get('/contracts/{contract}', [ContractController::class, 'show'])->name('contracts.show');
    Route::get('/contracts/{contract}/edit', [ContractController::class, 'edit'])->name('contracts.edit');
    Route::put('/contracts/{contract}', [ContractController::class, 'update'])->name('contracts.update');
    Route::patch('/contracts/{contract}/submit', [ContractController::class, 'submit'])->name('contracts.submit');
    Route::patch('/contracts/{contract}/complete', [ContractController::class, 'complete'])->name('contracts.complete');
    Route::patch('/contracts/{contract}/approve', [ContractController::class, 'approve'])->name('contracts.approve');
    Route::patch('/contracts/{contract}/reject', [ContractController::class, 'reject'])->name('contracts.reject');
    Route::patch('/contracts/{contract}/sign', [ContractController::class, 'sign'])->name('contracts.sign');
    Route::patch('/contracts/{contract}/cancel', [ContractController::class, 'cancel'])->name('contracts.cancel');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{notification}/open', [NotificationController::class, 'read'])->name('notifications.open');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    Route::prefix('admin')->middleware('role:admin')->name('admin.')->group(function (): void {
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
        Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
        Route::patch('/users/{user}/activate', [AdminUserController::class, 'activate'])->name('users.activate');
        Route::patch('/users/{user}/deactivate', [AdminUserController::class, 'deactivate'])->name('users.deactivate');
    });
});
