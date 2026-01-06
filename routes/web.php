<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;

// 1. ໜ້າທຳອິດໃຫ້ໄປທີ່ Login
Route::get('/', function () { 
    return redirect('/login'); 
});

// 2. ລະບົບ Login / Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. ກຸ່ມທີ່ຕ້ອງຜ່ານການ Login ກ່ອນ (Middleware: auth)
Route::middleware(['auth'])->group(function () {
    
    // --- Admin Group: ສະເພາະຜູ້ດູແລລະບົບ ---
    Route::middleware(['checkRole:admin'])->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
        
        // ຈັດການຜູ້ໃຊ້
        Route::get('/admin/users', [AdminController::class, 'userIndex'])->name('admin.users.index');
        Route::post('/admin/users/store', [AdminController::class, 'userStore'])->name('admin.users.store');
        
        // ຈັດການແຈ້ງການ (Notifications)
        Route::get('/admin/notifications', [AdminController::class, 'notiIndex'])->name('admin.noti.index');
        Route::post('/admin/notifications/store', [AdminController::class, 'notiStore'])->name('admin.noti.store');

        // ຈັດການໂຄສະນາ (Ads)
        Route::get('/admin/ads', [AdminController::class, 'adIndex'])->name('admin.ads.index');
        Route::post('/admin/ads/store', [AdminController::class, 'adStore'])->name('admin.ads.store');
        Route::delete('/admin/ads/delete/{id}', [AdminController::class, 'adDelete'])->name('admin.ads.delete');
    });

    // --- User Group: ສຳລັບພະນັກງານທົ່ວໄປ ---
    Route::middleware(['checkRole:user'])->group(function () {
        // ໜ້າຫຼັກ
        Route::get('/user/dashboard', [UserController::class, 'index'])->name('user.dashboard');
        
        // ເບິ່ງແຈ້ງການທັງໝົດ
        Route::get('/user/notifications', [UserController::class, 'allNotifications'])->name('user.notifications.all');
        
        // ລະບົບ Stock (ດຶງຈາກ API)
        Route::get('/index_stock', [UserController::class, 'stock'])->name('user.stock.index');
        
        // ລະບົບ Sell Out (ບັນທຶກການຂາຍ)
        Route::get('/sellout', [UserController::class, 'sellout'])->name('user.sellout.index');
    });

});