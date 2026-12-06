<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeatController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudioController;
use App\Http\Controllers\BookingController;


// Главная страница
Route::get('/', function () {
    return view('home');
})->name('home');

// Каталог и информационные страницы
Route::get('/beats', [BeatController::class, 'index'])->name('beats');
Route::get('/studios', [StudioController::class, 'index'])->name('studios');
Route::get('/studios/{id}', [StudioController::class, 'show'])->name('studios.show');
Route::get('/mixing', function () { return view('mixing'); })->name('mixing');
Route::get('/covers', function () { return view('covers'); })->name('covers');
Route::get('/licenses', function () { return view('licenses'); })->name('licenses');


// Авторизация и регистрация (только для гостей) + защита от DDoS
Route::middleware(['guest', 'throttle:login'])->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});


// Выход
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');



// middleware личный кабинет, корзина и оформление заказа

Route::middleware(['auth'])->group(function () {
    // Личный кабинет
    Route::get('/personalaccount', function () {
        return view('personalaccount');
    })->name('personalaccount');


    // Бронирование студий (Функция 12)
    Route::get('/studios/{id}', [StudioController::class, 'show'])->name('studios.show');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings/{id}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');

    // Корзина
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');

    // Оформление заказа
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [OrderController::class, 'store'])->middleware('throttle:checkout')->name('checkout.store');
    Route::get('/order/success/{id}', [OrderController::class, 'success'])->name('order.success');


    // Заказы
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');

    // Редактирование профиля
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
});


//админ панель
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Пользователи и заказы (только просмотр)
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');

    // Управление товарами (битами) — полный CRUD
    Route::get('/beats', [AdminController::class, 'beats'])->name('beats');
    Route::get('/beats/create', [AdminController::class, 'createBeat'])->name('beats.create');
    Route::post('/beats', [AdminController::class, 'storeBeat'])->name('beats.store');
    Route::get('/beats/{id}/edit', [AdminController::class, 'editBeat'])->name('beats.edit');
    Route::post('/beats/{id}', [AdminController::class, 'updateBeat'])->name('beats.update');
    Route::delete('/beats/{id}', [AdminController::class, 'deleteBeat'])->name('beats.delete');

    // Управление студиями — полный CRUD
    Route::get('/studios', [AdminController::class, 'studios'])->name('studios');
    Route::get('/studios/create', [AdminController::class, 'createStudio'])->name('studios.create');
    Route::post('/studios', [AdminController::class, 'storeStudio'])->name('studios.store');
    Route::get('/studios/{id}/edit', [AdminController::class, 'editStudio'])->name('studios.edit');
    Route::post('/studios/{id}', [AdminController::class, 'updateStudio'])->name('studios.update');
    Route::delete('/studios/{id}', [AdminController::class, 'deleteStudio'])->name('studios.delete');
});