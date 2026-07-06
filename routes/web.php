<?php

/**
 * ============================================================
 * ALL ROUTES — customer website + admin panel
 *
 * Website:  http://localhost:8000/
 * Admin:    http://localhost:8000/admin/login
 * ============================================================
 */

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\StoryController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EventsController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

// ----- CUSTOMER WEBSITE -----
Route::get('/', [HomeController::class, 'index']);
Route::get('/menu', [MenuController::class, 'index']);
Route::get('/about', [AboutController::class, 'index']);
Route::get('/contact', [ContactController::class, 'index']);
Route::get('/gallery', [GalleryController::class, 'index']);
Route::get('/events', [EventsController::class, 'index']);

Route::get('/reservations', [ReservationController::class, 'index']);
Route::post('/reservations', [ReservationController::class, 'store']);
Route::get('/reservations/success', [ReservationController::class, 'success']);

Route::get('/cart', [CartController::class, 'index']);
Route::post('/cart/add', [CartController::class, 'add']);
Route::post('/cart/update', [CartController::class, 'update']);
Route::post('/cart/coupon', [CartController::class, 'applyCoupon']);
Route::post('/cart/remove/{productId}', [CartController::class, 'remove']);

Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware('auth')->group(function () {
    Route::post('/cart/checkout', [CartController::class, 'checkout']);
    Route::get('/cart/success/{orderId}', [CartController::class, 'success']);

    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/profile', [AuthController::class, 'updateProfile']);
    Route::get('/profile/orders', [AuthController::class, 'orders']);
    Route::get('/profile/rewards', [AuthController::class, 'rewards']);
    Route::post('/profile/redeem', [AuthController::class, 'redeemPoints']);
});

// ----- ADMIN LOGIN -----
Route::get('/admin/login', [LoginController::class, 'show']);
Route::post('/admin/login', [LoginController::class, 'login']);
Route::post('/admin/logout', [LoginController::class, 'logout']);

// ----- ADMIN PAGES (login required) -----
Route::middleware(['auth', 'admin.web'])->group(function () {

    Route::get('/admin', [DashboardController::class, 'index']);

    Route::get('/admin/categories', [CategoryController::class, 'index']);
    Route::get('/admin/categories/create', [CategoryController::class, 'create']);
    Route::post('/admin/categories', [CategoryController::class, 'store']);
    Route::get('/admin/categories/{id}/edit', [CategoryController::class, 'edit']);
    Route::put('/admin/categories/{id}', [CategoryController::class, 'update']);
    Route::delete('/admin/categories/{id}', [CategoryController::class, 'destroy']);

    Route::get('/admin/products', [ProductController::class, 'index']);
    Route::get('/admin/products/create', [ProductController::class, 'create']);
    Route::post('/admin/products', [ProductController::class, 'store']);
    Route::get('/admin/products/{id}/edit', [ProductController::class, 'edit']);
    Route::put('/admin/products/{id}', [ProductController::class, 'update']);
    Route::delete('/admin/products/{id}', [ProductController::class, 'destroy']);

    Route::get('/admin/coupons', [CouponController::class, 'index']);
    Route::get('/admin/coupons/create', [CouponController::class, 'create']);
    Route::post('/admin/coupons', [CouponController::class, 'store']);
    Route::get('/admin/coupons/{id}/edit', [CouponController::class, 'edit']);
    Route::put('/admin/coupons/{id}', [CouponController::class, 'update']);
    Route::delete('/admin/coupons/{id}', [CouponController::class, 'destroy']);

    Route::get('/admin/orders', [OrderController::class, 'index']);
    Route::patch('/admin/orders/{id}/status', [OrderController::class, 'updateStatus']);

    Route::get('/admin/reservations', [AdminReservationController::class, 'index']);
    Route::patch('/admin/reservations/{id}/status', [AdminReservationController::class, 'updateStatus']);
    Route::delete('/admin/reservations/{id}', [AdminReservationController::class, 'destroy']);

    Route::get('/admin/customers', [CustomerController::class, 'index']);
    Route::post('/admin/customers/{id}/bonus', [CustomerController::class, 'addBonus']);

    Route::get('/admin/gallery', [AdminGalleryController::class, 'index']);
    Route::get('/admin/gallery/create', [AdminGalleryController::class, 'create']);
    Route::post('/admin/gallery', [AdminGalleryController::class, 'store']);
    Route::get('/admin/gallery/{id}/edit', [AdminGalleryController::class, 'edit']);
    Route::put('/admin/gallery/{id}', [AdminGalleryController::class, 'update']);
    Route::delete('/admin/gallery/{id}', [AdminGalleryController::class, 'destroy']);

    Route::get('/admin/testimonials', [TestimonialController::class, 'index']);
    Route::get('/admin/testimonials/create', [TestimonialController::class, 'create']);
    Route::post('/admin/testimonials', [TestimonialController::class, 'store']);
    Route::get('/admin/testimonials/{id}/edit', [TestimonialController::class, 'edit']);
    Route::put('/admin/testimonials/{id}', [TestimonialController::class, 'update']);
    Route::delete('/admin/testimonials/{id}', [TestimonialController::class, 'destroy']);

    Route::get('/admin/events', [AdminEventController::class, 'index']);
    Route::get('/admin/events/create', [AdminEventController::class, 'create']);
    Route::post('/admin/events', [AdminEventController::class, 'store']);
    Route::get('/admin/events/{id}/edit', [AdminEventController::class, 'edit']);
    Route::put('/admin/events/{id}', [AdminEventController::class, 'update']);
    Route::delete('/admin/events/{id}', [AdminEventController::class, 'destroy']);

    Route::get('/admin/pages', [PageController::class, 'index']);
    Route::get('/admin/pages/create', [PageController::class, 'create']);
    Route::post('/admin/pages', [PageController::class, 'store']);
    Route::get('/admin/pages/{id}/edit', [PageController::class, 'edit']);
    Route::put('/admin/pages/{id}', [PageController::class, 'update']);
    Route::delete('/admin/pages/{id}', [PageController::class, 'destroy']);

    Route::get('/admin/story', [StoryController::class, 'index']);
    Route::get('/admin/story/create', [StoryController::class, 'create']);
    Route::post('/admin/story', [StoryController::class, 'store']);
    Route::get('/admin/story/{id}/edit', [StoryController::class, 'edit']);
    Route::put('/admin/story/{id}', [StoryController::class, 'update']);
    Route::delete('/admin/story/{id}', [StoryController::class, 'destroy']);

    Route::get('/admin/contact', [AdminContactController::class, 'index']);
    Route::get('/admin/contact/create', [AdminContactController::class, 'create']);
    Route::post('/admin/contact', [AdminContactController::class, 'store']);
    Route::get('/admin/contact/{id}/edit', [AdminContactController::class, 'edit']);
    Route::put('/admin/contact/{id}', [AdminContactController::class, 'update']);
    Route::delete('/admin/contact/{id}', [AdminContactController::class, 'destroy']);
});
