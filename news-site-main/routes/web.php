<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JournalistController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookingController;

// 1. Главная страница (перенаправляет на каталог обуви)
Route::get('/', function () {
    return redirect('/catalog');
});

// 2. Авторизация и регистрация
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Каталог обуви (Чудо Обувь)
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');

// 4. Корзина
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// 5. Оформление заказа
Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [OrderController::class, 'store'])->name('checkout.store');

// 6. Раздел Журналиста (для старых лаб)
Route::middleware(['auth', 'role:journalist'])->group(function () {
    Route::get('/journalist', [JournalistController::class, 'create']);
    Route::post('/journalist', [JournalistController::class, 'store']);
});

// 7. Категории (для старых лаб)
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/category/{id}', [CategoryController::class, 'show']);

// 8. Админка (для старых лаб + управление заказами можно добавить сюда)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index']);
    Route::delete('/admin/text/{id}', [AdminController::class, 'deleteText']);
    Route::post('/admin/user/{id}/role', [AdminController::class, 'changeRole']);
    Route::post('/admin/booking/cancel/{id}', [AdminController::class, 'cancelBooking']);
});

// 9. Бронирование (для старых лаб)
Route::middleware(['auth'])->group(function () {
    Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');
    Route::get('/booking/create/{tableId}', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('booking.my');
    Route::post('/booking/cancel/{id}', [BookingController::class, 'cancel'])->name('booking.cancel');
});