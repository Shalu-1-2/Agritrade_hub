<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\FarmerController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\MerchantController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [MainController::class, 'ShowIndex'])->name('home');
Route::get('/index', [MainController::class, 'ShowIndex']);
Route::get('/aboutus', [MainController::class, 'ShowAboutUs']);
Route::get('/ContactUs', [MainController::class, 'ShowContactUs']);
Route::post('/ContactUs', [MainController::class, 'SubmitEnquiry']);
Route::get('/OurServices', [MainController::class, 'ShowOurServices']);

// Registration
Route::get('/FarmerRegistration', [MainController::class, 'ShowFarmerRegistration']);
Route::post('/FarmerRegistration', [MainController::class, 'FarmerRegistration']);
Route::get('/MerchantRegistration', [MainController::class, 'ShowMerchantRegistration']);
Route::post('/MerchantRegistration', [MainController::class, 'MerchantRegistration']);

// Login
Route::get('/AdminLogin', [MainController::class, 'ShowAdminLogin']);
Route::post('/AdminLogin', [MainController::class, 'AdminLogin']);
Route::get('/FarmerLogin', [MainController::class, 'ShowFarmerLogin']);
Route::post('/FarmerLogin', [MainController::class, 'FarmerLogin']);
Route::get('/MerchantLogin', [MainController::class, 'ShowMerchantLogin']);
Route::post('/MerchantLogin', [MainController::class, 'MerchantLogin']);

// Admin Zone
Route::prefix('Admin')->group(function () {
    Route::get('/AdminDashboard', [AdminController::class, 'ShowAdminDashboard']);
    Route::get('/dashboard', [AdminController::class, 'ShowAdminDashboard']);
    Route::get('/ViewOrder', [AdminController::class, 'ShowViewOrder']);
    Route::get('/ManageFarmer', [AdminController::class, 'ShowManageFarmer']);
    Route::get('/DeleteFarmer', [AdminController::class, 'DeleteFarmer']);
    Route::get('/ManageMerchant', [AdminController::class, 'ShowManageMerchant']);
    Route::get('/MerchantStatus', [AdminController::class, 'UpdateMerchantStatus']);
    Route::get('/DeleteMerchant', [AdminController::class, 'DeleteMerchant']);
    Route::get('/ManageEnquiry', [AdminController::class, 'ShowManageEnquiry']);
    Route::get('/ProductCategory', [AdminController::class, 'ShowProductCategory']);
    Route::post('/ProductCategory', [AdminController::class, 'ProductCategory']);
    Route::get('/ChangePassword', [AdminController::class, 'ShowChangePassword']);
    Route::post('/ChangePassword', [AdminController::class, 'ChangePassword']);
    Route::get('/logout', [AdminController::class, 'logout']);
});

// Farmer Zone
Route::prefix('Farmer')->group(function () {
    Route::get('/FarmerDashboard', [FarmerController::class, 'ShowFarmerDashboard']);
    Route::get('/dashboard', [FarmerController::class, 'ShowFarmerDashboard']);
    Route::get('/ViewOrder', [FarmerController::class, 'ShowViewOrder']);
    Route::get('/ManageCategory', [FarmerController::class, 'ShowManageCategory']);
    Route::get('/AddProduct', [FarmerController::class, 'ShowAddProduct']);
    Route::post('/AddProduct', [FarmerController::class, 'AddProduct']);
    Route::get('/ChangePassword', [FarmerController::class, 'ShowChangePassword']);
    Route::post('/ChangePassword', [FarmerController::class, 'ChangePassword']);
    Route::get('/logout', [FarmerController::class, 'logout']);
});

Route::get('/EditProduct/{id}', [FarmerController::class, 'EditProduct'])->name('farmer.product.edit');
Route::post('/UpdateProduct/{id}', [FarmerController::class, 'UpdateProduct'])->name('farmer.product.update');


// Merchant Zone
Route::prefix('Merchant')->group(function () {
    Route::get('/MerchantDashboard', [MerchantController::class, 'ShowMerchantDashboard']);
    Route::get('/dashboard', [MerchantController::class, 'ShowMerchantDashboard']);
    Route::get('/MyOrders', [MerchantController::class, 'ShowMyOrder']);
    Route::get('/BuyProduct', [MerchantController::class, 'ShowBuyProduct']);
    Route::get('/create-order', [MerchantController::class, 'createRazorpayOrder']);
    Route::post('/verify_payment', [MerchantController::class, 'verifyPayment']);
    Route::get('/ChangePassword', [MerchantController::class, 'ShowChangePassword']);
    Route::post('/ChangePassword', [MerchantController::class, 'ChangePassword']);
    Route::get('/logout', [MerchantController::class, 'logout']);
    Route::get('/Logout', [MerchantController::class, 'logout']);
});
