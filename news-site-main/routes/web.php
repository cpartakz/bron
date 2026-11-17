<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JournalistController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/booking'); // Теперь при заходе на сайт сразу открывается бронирование
});

// 2. Авторизация и регистрация
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Раздел Журналиста (защищен Middleware)
Route::middleware(['auth', 'role:journalist'])->group(function () {
    Route::get('/journalist', [JournalistController::class, 'create']);
    Route::post('/journalist', [JournalistController::class, 'store']);
});

// 4. Категории (список всех и конкретная категория)
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/category/{id}', [CategoryController::class, 'show']);

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index']);
    Route::delete('/admin/text/{id}', [AdminController::class, 'deleteText']);
    Route::post('/admin/user/{id}/role', [AdminController::class, 'changeRole']);
    Route::post('/admin/booking/cancel/{id}', [AdminController::class, 'cancelBooking']); // <-- НОВОЕ
});

// 6. БРОНИРОВАНИЕ СТОЛИКОВ (только для авторизованных пользователей)
Route::middleware(['auth'])->group(function () {
    // Список всех столиков
    Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');
    
    // Форма бронирования конкретного столика
    Route::get('/booking/create/{tableId}', [BookingController::class, 'create'])->name('booking.create');
    
    // Сохранение брони
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    
    // Страница "Мои брони"
    Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('booking.my');
    
    // Отмена брони
    Route::post('/booking/cancel/{id}', [BookingController::class, 'cancel'])->name('booking.cancel');
});