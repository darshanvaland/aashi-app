<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LoginApiController;
Use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\BannerApiController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\SalesManApiController;
use App\Http\Controllers\Api\CartApiController;
use App\Http\Controllers\Api\GlobalApiController;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Api\VersionController;
route::Post('/login' , [LoginApiController::class , 'login']);

Route::middleware(['jwt.verify'])->group(function () {
    route::Post('/logout' , [LoginApiController::class , 'logout']);

    Route::get('/get-category', [CategoryApiController::class, 'get_category']);
    route::get('/get-banner', [BannerApiController::class, 'get_banner']);  
    //26-07-25 Agam
    // Product Details API
    Route::get('/product-details/{id}', [ProductApiController::class, 'getproductDeatils']);

    // New Arrivals Products API
    Route::get('/new-arrivals', [ProductApiController::class, 'newArrivals']);

    // Product Lisitng API
    Route::Post('/all-products' , [ProductApiController::class, 'allProducts']); 

    // Filter List API
    route::get('/filter-products', [ProductApiController::class, 'filterProducts']);

    // Filter Products List API
    route::Post('/filter-products-list', [ProductApiController::class, 'filterProductsList']);

    // salesman profile API
    Route::get('/salesman/profile', [SalesManApiController::class, 'Salesmanprofile']);
    Route::post('/salesman/update-profile', [SalesManApiController::class, 'updateProfile']);
    // City State Country API
    Route::get('/country-state-city', [GlobalApiController::class, 'getLocationHierarchy']);

    // Cart API
    route::post('/add-to-cart', [CartApiController::class, 'addToCart']);


    // similare products APi
    route::get('/similar-products/{id}', [ProductApiController::class, 'similarProducts']);

    // Cart listing APIs
    route::get('/cart-listing/{id}', [CartApiController::class, 'cartListing']);

    // Cart delete API
    route::post('/cart-delete', [CartApiController::class, 'deleteCart']);

    // Order Creation API
    route::post('/create-order', [OrderApiController::class, 'CreateOrder']);

    // Order Listing API
    route::post('/order-listing', [OrderApiController::class, 'orderListing']);

    // Order Details API
    route::get('/order-details/{order_id}', [OrderApiController::class, 'orderDetails']);

    // Order Cancel API
    route::post('/order-cancel/{order_id}', [OrderApiController::class, 'orderCancel']);

    // Order Repeat API
    route::post('/order-repeat/{order_id}', [OrderApiController::class, 'orderRepeat']);

    // Salesman Achievements API
    route::get('/salesman-achievements', [SalesManApiController::class, 'salesmanAchievements']);

    // FeedBack Store Api 
    route::post('/feed-back-store' , [SalesManApiController::class , 'FeedBackStore']);

    // Sales Performance Api 
    route::post('/sales-performance' , [SalesManApiController::class , 'SalesPerformance']);

    // trending Product APi
    route::get('/trending-products' , [OrderApiController::class , 'trendingProducts']);
    
    // NOTIFICATION APi
    route::get('/notifications/{salesman_id}' , [SalesManApiController::class , 'Notifications']);
});

route::get('app-version' , [VersionController::class , 'appVersion']);