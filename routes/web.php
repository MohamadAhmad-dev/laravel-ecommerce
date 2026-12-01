<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SlideController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

Route::get('/',[MainController::class,'home'])->name('home');
Route::get('/products/{product}',[ProductController::class,'showProduct'])->name('product.show');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'cartPage'])->name('cart.page');
Route::post('/cart/increase/{id}', [CartController::class, 'increase'])->name('cart.increase');
Route::post('/cart/decrease/{id}', [CartController::class, 'decrease'])->name('cart.decrease');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');


Route::middleware(['guest'])->group(function(){
    Route::get('/register',[AuthController::class,'registerPage'])->name('register');
    Route::get('/login',[AuthController::class,'loginPage'])->name('login');
    Route::post('/register',[AuthController::class,'register'])->name('register.actions');
    Route::post('/login',[AuthController::class,'login'])->name('login.actions');   
});

Route::post('/logout',[AuthController::class,'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth','admin'])->group(function(){
    Route::get('/admin/home',[AdminController::class,'home'])->name('admin.home');

    Route::get('/admin/users/all',[AdminController::class,'allUsers'])->name('users.all');
    Route::get('/admin/users/active',[AdminController::class,'activeUsers'])->name('users.active');
    Route::get('/admin/users/deleted',[AdminController::class,'deletedUsers'])->name('users.deleted');
    Route::post('/admin/users/{user}/delete',[AdminController::class,'deleteUser'])->middleware('can:delete,user')->name('user.delete');
    Route::post('/admin/users/{id}/restore',[AdminController::class,'restoreUser'])->name('user.restore');
    Route::post('/admin/users/{id}/forceDelete',[AdminController::class,'forceDeleteUser'])->name('user.forceDelete');
    Route::post('/admin/users/{user}/toggle',[AdminController::class,'toggleUser'])->middleware('can:toggleAdmin,user')->name('user.toggle');

    Route::get('/admin/products',[ProductController::class,'products'])->name('products');
    Route::post('/admin/products',[ProductController::class,'addProduct'])->name('product.add');
    Route::post('/admin/products/{product}/delete',[ProductController::class,'deleteProduct'])->name('product.delete');
    Route::get('/admin/products/{product}/edit', [ProductController::class, 'editProduct'])->name('product.edit');
    Route::post('/admin/products/{product}/edit', [ProductController::class, 'updateProduct'])->name('product.update');

    Route::get('/admin/products/{product}/images', [ProductController::class, 'productImages'])->name('product.images');
    Route::post('/admin/products/{product}/images',[ProductController::class,'addImage'])->name('product.images.add');
    Route::post('/admin/products/images/{image}/delete', [ProductController::class, 'deleteImage'])->name('product.image.delete');

    Route::get("/admin/tags",[TagController::class,'tags'])->name('tags');
    Route::post('/admin/tags',[TagController::class,'addTag'])->name('tags.add');
    Route::get("/admin/tags/{tag}/edit",[TagController::class,'editTag'])->name('tags.edit');
    Route::post('/admin/tag/{tag}/edit',[TagController::class,'updateTag'])->name('tags.update');
    Route::post('/admin/tag/{tag}/delete',[TagController::class,'deleteTag'])->name('tags.delete');

    Route::get('/admin/products/{product}/tags', [TagController::class, 'productTagsPage'])->name('product.tags');
    Route::post('/admin/products/{product}/tags', [TagController::class, 'addProductTag'])->name('product.tags.add');
    Route::post('/admin/products/{product}/tags/{tag}', [TagController::class, 'deleteProductTag'])->name('product.tags.delete');

    Route::get('/admin/slides', [SlideController::class, 'slides'])->name('slides');
    Route::post('/admin/slides', [SlideController::class, 'addSlide'])->name('slides.add');
    Route::get('/admin/slides/{slide}/edit', [SlideController::class, 'editSlide'])->name('slides.edit');
    Route::post('/admin/slides/{slide}/update', [SlideController::class, 'updateSlide'])->name('slides.update');
    Route::post('/admin/slides/{slide}/delete', [SlideController::class, 'deleteSlide'])->name('slides.delete');
    
    Route::get('/admin/categories', [CategoryController::class, 'categories'])->name('categories');
    Route::post('/admin/categories', [CategoryController::class, 'addCategory'])->name('categories.add');
    Route::get('/admin/categories/{category}/edit', [CategoryController::class, 'editCategory'])->name('categories.edit');
    Route::post('/admin/categories/{category}/update', [CategoryController::class, 'updateCategory'])->name('categories.update');
    Route::post('/admin/categories/{category}/delete', [CategoryController::class, 'deleteCategory'])->name('categories.delete');
});

Route::middleware(['auth'])->group(function(){
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [CartController::class, 'placeOrder'])->name('checkout.place');

    Route::get('/orders', [CartController::class, 'orders'])->name('orders');
    Route::get('/orders/{order}', [CartController::class, 'orderDetails'])->name('orders.details');
});

