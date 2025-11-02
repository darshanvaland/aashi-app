<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\SalesManController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\PatternController;
use App\Http\Controllers\Admin\ProductTypeController;
use App\Http\Controllers\Admin\ProductFeatureController;
use App\Http\Controllers\Admin\FeedBackController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\OrderController;

route::middleware('guest')->group(function(){
    route::get('/register' , [LoginController::class , 'register_page'])->name('register');
    route::post('/register' , [LoginController::class , 'register'])->name('register');
    route::get('/login',[LoginController::class , 'login_page'])->name('login');
    route::Post('/login',[LoginController::class , 'login'])->name('login');
});

    // that is access for admin and super admin;
    route::middleware(['auth' , 'role:admin,super_admin'])->group(function(){
    route::get('/' , [DashboardController::class , 'index'])->name('dashboard');
    route::post('/logout' , [LoginController::class , 'logout'])->name('logout');

    // for admin profile
    route::get('/admin-profile', [AdminProfileController::class , 'getProfile'])->name('getprofile');
    route::post('/admin-profile-update', [AdminProfileController::class , 'ProfileUpdate'])->name('profile.update');

    // for category crud 
    route::get('/category', [CategoryController::class , 'index'])->name('category');
    Route::post('/category_store', [CategoryController::class, 'store'])->name('category.store');
    Route::post('/category/update/{id}', [CategoryController::class, 'update'])->name('category.update');
    // route::Post('/categoryStoreAndUpdate' , [CategoryController::class , 'storeAndUpdate'])->name('categoryStoreAndUpdate');
    Route::get('/category_get_data', [CategoryController::class, 'getData'])->name('category_get_data');
    Route::get('/category/edit/{id}', [CategoryController::class, 'edit'])->name('category.edit');
    Route::delete('/category/delete/{id}', [CategoryController::class, 'destroy'])->name('category.delete');

    // sub categorys
    route::get('/sub-category' , [SubCategoryController::class , 'index'])->name('sub_category');
    route::Post('/subcategoryStoreAndUpdate' , [SubCategoryController::class , 'SubCategorystoreAndUpdate'])->name('subcategoryStoreAndUpdate');
    Route::get('/sub_category_get_data', [SubCategoryController::class, 'SubCategoryGetData'])->name('sub_category_get_data');
    Route::get('/sub_category/edit/{id}', [SubCategoryController::class, 'edit'])->name('sub_category.edit');
    Route::delete('/sub_category/delete/{id}', [SubCategoryController::class, 'destroy'])->name('sub_category.delete');

    // Brand
    route::get('/brand' , [BrandController::class , 'index'])->name('brand');
    route::Post('/brandStoreAndUpdate' , [BrandController::class , 'BrandstoreAndUpdate'])->name('brandStoreAndUpdate');
    Route::get('/brand_get_data', [BrandController::class, 'BrandGetData'])->name('brand_get_data');
    Route::get('/brand/edit/{id}', [BrandController::class, 'edit'])->name('brand.edit');
    Route::delete('/brand/delete/{id}', [BrandController::class, 'destroy'])->name('brand.delete');
     // Material
    route::get('/material' , [MaterialController::class , 'index'])->name('material');
    route::Post('/materialStoreAndUpdate' , [MaterialController::class , 'MaterialstoreAndUpdate'])->name('materialStoreAndUpdate');
    Route::get('/material_get_data', [MaterialController::class, 'MaterialGetData'])->name('material_get_data');
    Route::get('/material/edit/{id}', [MaterialController::class, 'edit'])->name('material.edit');
    Route::delete('/material/delete/{id}', [MaterialController::class, 'destroy'])->name('material.delete');

    // Pattern
    route::get('/pattern' , [PatternController::class , 'index'])->name('pattern');
    route::Post('/patternStoreAndUpdate' , [PatternController::class , 'PatternstoreAndUpdate'])->name('patternStoreAndUpdate');
    Route::get('/pattern_get_data', [PatternController::class, 'PatternGetData'])->name('pattern_get_data');
    Route::get('/pattern/edit/{id}', [PatternController::class, 'edit'])->name('pattern.edit');
    Route::delete('/pattern/delete/{id}', [PatternController::class, 'destroy'])->name('pattern.delete');
    
    // Product type
    route::get('/product-type' , [ProductTypeController::class , 'index'])->name('producttype');
    route::Post('/producttypeStoreAndUpdate' , [ProductTypeController::class , 'ProductTypeGetDatastoreAndUpdate'])->name('producttypeStoreAndUpdate');
    Route::get('/product_type_get_data', [ProductTypeController::class, 'ProductTypeGetData'])->name('producttype_get_data');
    Route::get('/product-type/edit/{id}', [ProductTypeController::class, 'edit'])->name('producttype.edit');
    Route::delete('/product-type/delete/{id}', [ProductTypeController::class, 'destroy'])->name('producttype.delete');

        //Product Features
    route::get('/product-feature', [ProductFeatureController::class , 'index'])->name('productfeature');
    Route::post('/productfeature_store', [ProductFeatureController::class, 'store'])->name('productfeature.store');
    Route::post('/productfeature/update/{id}', [ProductFeatureController::class, 'update'])->name('productfeature.update');
    Route::get('/product_feature_get_data', [ProductFeatureController::class, 'getData'])->name('product_feature_get_data');
    Route::get('/productfeature/edit/{id}', [ProductFeatureController::class, 'edit'])->name('productfeature.edit');
    Route::delete('/productfeature/delete/{id}', [ProductFeatureController::class, 'destroy'])->name('productfeature.delete');
 
    //product Crud 
    route::get('/product' , [ProductController::class , 'index'])->name('product');
    route::get('/add/product' , [ProductController::class , 'createProduct'])->name('product.addProduct');
    route::post('/product/store' , [ProductController::class , "ProductStore"])->name('product.store');
    route::get("/getProductData" , [ProductController::class , "getProductData"])->name('getProductData');
    route::get('/edit/product/{id}' , [ProductController::class , 'EditProduct'])->name('product.edit');
    route::delete("/delete/product/{id}" , [ProductController::class , 'DestoryProduct'])->name('product.delete');
    route::Post('/update/product/{id}' , [ProductController::class , 'UpdateProduct'])->name('product.update');

     //salesman Crud 
    route::get('/sales-man' , [SalesManController::class , 'index'])->name('salesman');
    route::get('/add/sales-man' , [SalesManController::class , 'createSalesman'])->name('salesman.addSalesman');
    route::post('/sales-man/store' , [SalesManController::class , "salesmanstore"])->name('salesman.store');
    route::get("/getSalesmanData" , [SalesManController::class , "getSalesmanData"])->name('getSalesmanData');
    route::get('/edit/sales-man/{id}' , [SalesManController::class , 'editSalesman'])->name('salesman.edit');
    route::delete("/delete/sales-man/{id}" , [SalesManController::class , 'DestoryProduct'])->name('salesman.delete');
    route::Post('/update/sales-man/{id}' , [SalesManController::class , 'updateSalesman'])->name('salesman.update');
    Route::get('/get-states-by-country/{id}', [SalesManController::class, 'getStates']);
    Route::get('/get-cities-by-state/{id}', [SalesManController::class, 'getCities']);

     // for banners
    route::get('/banners' , [BannerController::class , 'banners'])->name('banners');
    route::post('/banners/store' , [BannerController::class , 'storeBanners'])->name('banners.store');
    route::get('/banners/getData', [BannerController::class, 'getBannersData'])->name('banners.getData');
    route::get('/banners/edit/{id}', [BannerController::class, 'editBanners'])->name('banners.edit');
    route::post('/banners/update/{id}', [BannerController::class, 'updateBanners'])->name('banners.update');
    route::delete('/banners/delete/{id}', [BannerController::class, 'destroyBanners'])->name('banners.delete');

    // feed Back 
    route::get('/feedback' , [FeedBackController::class , 'index'])->name('feedback');

    //order module start
    // for order
    route::get('/order-detials/{id}' , [OrderController::class , 'OrderDetails'])->name('order.details');
    route::get('/order' , [OrderController::class , 'index'])->name('order');
    route::get('/order/getData', [OrderController::class, 'getOrderData'])->name('getOrderData');
    route::delete('/order/delete/{id}', [OrderController::class, 'DestoryOrder'])->name('order.delete');
    Route::post('/orders/{id}/update-status', [OrderController::class, 'updateStatus'])->name('order.updateStatus');

    //dashbord dyanamic
    Route::get('/dashboard/summary', [DashboardController::class, 'getSummary'])->name('dashboard.summary');
    

    // download sample file 
    Route::get('/sample-download', [ProductController::class, 'downloadProductImportSample'])->name('sample.download');

    Route::get('/products/import', [ProductController::class, 'importPage'])->name('product.importPage');
    Route::post('/products/import', [ProductController::class, 'importProductsFromExcel'])->name('product.import');


});


// that is only for front-user  
route::middleware(['auth' , 'role:sales'])->group(function(){
    route::get('/front-dashboard' , function() {
        return 'Front-user'; 
    });
    // route::post('/logout' , [LoginController::class , 'logout'])->name('logout');

}); 