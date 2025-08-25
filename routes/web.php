<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
//  MEMBER
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\LoginController;
use App\Http\Controllers\User\BlogListController;
use App\Http\Controllers\User\CommentController;
use App\Http\Controllers\User\ProductController;
use App\Http\Controllers\User\CartController;
// ADMIN
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
// MAIL
use App\Http\Controllers\User\MailController;


Auth::routes();
// ================================! ADMIN !=====================================================
Route::group([
    'middleware' => ['admin']
], function () {
    // Route trang dashboard
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Route trang profile
    Route::get('/admin/profile', [ProfileController::class, 'show'])->name('admin.profile');
    Route::put('/admin/profile', [ProfileController::class, 'update'])->name('admin.profile.update');
    // Route trang country 
    Route::get('/admin/country', [CountryController::class, 'index'])->name('admin.country');
    Route::get('/admin/add-country', [CountryController::class, 'create'])->name('admin.country.add');
    Route::post('/admin/add-country', [CountryController::class, 'store'])->name('admin.country.store');
    Route::get('/admin/country/{id}/edit', [CountryController::class, 'edit'])->name('admin.country.edit');
    Route::put('/admin/country/{id}', [CountryController::class, 'update'])->name('admin.country.update');
    Route::delete('/admin/country/{id}', [CountryController::class, 'destroy'])->name('admin.country.delete');
    // Route trang blog
    Route::get('/admin/blog', [BlogController::class, 'index'])->name('admin.blog');
    Route::get('/admin/add-blog', [BlogController::class, 'create'])->name('admin.blog.add');
    Route::post('/admin/add-blog', [BlogController::class, 'store'])->name('admin.blog.store');
    Route::get('/admin/blog/{id}/edit', [BlogController::class, 'edit'])->name('admin.blog.edit');
    Route::put('/admin/blog/{id}', [BlogController::class, 'update'])->name('admin.blog.update');
    Route::delete('/admin/blog/{id}', [BlogController::class, 'destroy'])->name('admin.blog.delete');
    // Route trang category
    Route::get('/admin/category', [CategoryController::class, 'index'])->name('admin.category');
    Route::get('/admin/add-category', [CategoryController::class, 'create'])->name('admin.category.add');
    Route::post('/admin/add-category', [CategoryController::class, 'store'])->name('admin.category.store');
    Route::get('/admin/category/{id}/edit', [CategoryController::class, 'edit'])->name('admin.category.edit');
    Route::put('/admin/category/{id}', [CategoryController::class, 'update'])->name('admin.category.update');
    Route::delete('/admin/category/{id}', [CategoryController::class, 'destroy'])->name('admin.category.delete');
    // Route trang brand
    Route::get('/admin/brand', [BrandController::class, 'index'])->name('admin.brand');
    Route::get('/admin/add-brand', [BrandController::class, 'create'])->name('admin.brand.add');
    Route::post('/admin/add-brand', [BrandController::class, 'store'])->name('admin.brand.store');
    Route::get('/admin/brand/{id}/edit', [BrandController::class, 'edit'])->name('admin.brand.edit');
    Route::put('/admin/brand/{id}', [BrandController::class, 'update'])->name('admin.brand.update');
    Route::delete('/admin/brand/{id}', [BrandController::class, 'destroy'])->name('admin.brand.delete');
});

// ================================! FRONTEND !=====================================================

Route::group([
    'middleware' => ['memberIsLogin']
], function () {
    // Acount
    Route::get('/member/account/update', [UserController::class, 'show'])->name('frontend.member.account');
    Route::put('/member/account/update', [UserController::class, 'edit'])->name('frontend.member.account-update');
    Route::post('/member/logout', [LoginController::class, 'logout'])->name('frontend.member.logout');
    // Product
    Route::get('/member/product/add', [ProductController::class, 'create'])->name('frontend.member.product-add');
    Route::post('/member/product/add', [ProductController::class, 'store'])->name('frontend.member.product-store');
    Route::get('/member/product/{id}/edit', [ProductController::class, 'edit'])->name('frontend.member.product-edit');
    Route::put('/member/product/{id}', [ProductController::class, 'update'])->name('frontend.member.product-update');
    Route::delete('/member/product/{id}', [ProductController::class, 'destroy'])->name('frontend.member.product-delete');
    // Blog
    Route::post('/member/blog/rate/ajax', [BlogListController::class, 'ajaxRate'])->name('member.blog-rate.ajax');
    Route::post('member/blog/comment/ajax', [CommentController::class, 'store'])->name('member.blog-comment.ajax');
});
Route::group([
    'middleware' => ['member']
], function () {
    // Route Login
    Route::get('/member/login', [LoginController::class, 'index'])->name('frontend.member.login-page');
    Route::post('/member/login', [LoginController::class, 'login'])->name('frontend.member.login');
});

// trang chu 
Route::get('/', [UserController::class, 'index'])->name('frontend.member.index');
// Route Blog
Route::get('/member/blog-list', [BlogListController::class, 'index'])->name('frontend.member.blog-list');
Route::get('/member/blog/{id}', [BlogListController::class, 'show'])->name('frontend.member.blog-detail');
// Route User
Route::get('/member/register', [UserController::class, 'create'])->name('frontend.member.register');
Route::post('/member/store', [UserController::class, 'store'])->name('frontend.member.store');
// Route Product
Route::get('/member/product/view', [ProductController::class, 'index'])->name('frontend.member.product-view');
Route::get('/member/product/{id}', [ProductController::class, 'show'])->name('frontend.member.product-detail');
Route::get('/search', [ProductController::class, 'search'])->name('frontend.member.product-search');
// Route Cart
Route::get('/member/cart/view', [CartController::class, 'index'])->name('frontend.member.cart-view');
Route::post('/member/cart/add', [CartController::class, 'add'])->name('frontend.member.cart-add');
Route::post('/member/cart/update', [CartController::class, 'update'])->name('frontend.member.cart-update');
Route::post('/member/cart/remove', [CartController::class, 'remove'])->name('frontend.member.cart-remove');
Route::get('/member/cart/checkout', [CartController::class, 'checkoutView'])->name('frontend.member.cart-checkout');
Route::post('/member/cart/checkout', [CartController::class, 'checkout'])->name('frontend.member.cart-checkout-action');
// Route Mail
Route::get('/member/send-mail', [MailController::class, 'index'])->name('frontend.member.mail-send');
