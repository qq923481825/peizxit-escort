<?php
use think\facade\Route;

// ---------- API 用户端 ----------
Route::group('api', function () {
    Route::get('index', 'api/index/index');
    Route::post('auth/login', 'api/Auth/login');
    Route::post('auth/refresh-token', 'api/Auth/refreshToken');

    Route::get('home', 'api/Home/index');
    Route::get('service/categories', 'api/Home/categories');
    Route::get('service/products', 'api/Home/products');
    Route::get('service/products/:id', 'api/Home/productDetail');
    Route::get('hospitals', 'api/Home/hospitals');
    Route::get('hospitals/:id/departments', 'api/Home/departments');

    // 需登录
    Route::group(function () {
        Route::get('member/profile', 'api/Auth/profile');
        Route::post('orders/price', 'api/Order/price');
        Route::post('orders', 'api/Order/create');
        Route::get('orders', 'api/Order/lists');
        Route::get('orders/:orderNo', 'api/Order/detail');
        Route::post('orders/:orderNo/cancel', 'api/Order/cancel');
        Route::post('orders/:orderNo/confirm', 'api/Order/confirm');
        Route::post('orders/:orderNo/evaluate', 'api/Order/evaluate');
        Route::post('orders/:orderNo/pay', 'api/Order/pay');
        Route::post('refunds', 'api/Order/refund');
    })->middleware(\app\api\middleware\ApiAuth::class);
});

// ---------- 陪诊员端 ----------
Route::group('companion', function () {
    Route::group(function () {
        Route::get('profile', 'companion/Companion/profile');
        Route::post('online', 'companion/Companion/online');
        Route::post('offline', 'companion/Companion/offline');
        Route::post('location', 'companion/Companion/location');
        Route::get('orders', 'companion/Companion/orders');
        Route::post('orders/:orderNo/accept', 'companion/Companion/accept');
        Route::post('orders/:orderNo/reject', 'companion/Companion/reject');
        Route::post('orders/:orderNo/start', 'companion/Companion/start');
        Route::post('orders/:orderNo/records', 'companion/Companion/records');
        Route::post('orders/:orderNo/complete', 'companion/Companion/complete');
        Route::get('account', 'companion/Companion/account');
    })->middleware(\app\api\middleware\ApiAuth::class);
});

// ---------- 商户端 ----------
Route::group('merchant', function () {
    Route::get('dashboard', 'merchant/Merchant/dashboard');
    Route::get('orders', 'merchant/Merchant/orders');
    Route::get('companions', 'merchant/Merchant/companions');
    Route::get('statistics', 'merchant/Merchant/statistics');
});

// ---------- 管理后台 ----------
Route::group('admin', function () {
    Route::post('login', 'admin/AdminAuth/login');
    Route::group(function () {
        Route::get('profile', 'admin/AdminAuth/profile');
        Route::get('statistics', 'admin/Dashboard/statistics');
        Route::get('users', 'admin/Manage/users');
        Route::put('users/:id/status', 'admin/Manage/userStatus');
        Route::get('companions', 'admin/Manage/companions');
        Route::post('companions/:id/audit', 'admin/Manage/companionAudit');
        Route::get('merchants', 'admin/Manage/merchants');
        Route::get('orders', 'admin/Manage/orders');
        Route::get('orders/:orderNo', 'admin/Manage/orderDetail');
        Route::post('orders/:orderNo/dispatch', 'admin/Manage/orderDispatch');
        Route::post('orders/:orderNo/refund', 'admin/Manage/orderRefund');
        Route::get('products', 'admin/Manage/products');
        Route::post('products/save', 'admin/Manage/productSave');
        Route::get('categories', 'admin/Manage/categories');
        Route::get('hospitals', 'admin/Manage/hospitals');
        Route::post('hospitals/save', 'admin/Manage/hospitalSave');
        Route::get('finance/ledgers', 'admin/Manage/ledgers');
        Route::get('finance/withdraws', 'admin/Manage/withdraws');
        Route::post('finance/withdraws/:id/audit', 'admin/Manage/withdrawAudit');
        Route::get('configs', 'admin/Manage/configs');
        Route::post('configs/save', 'admin/Manage/configSave');
    })->middleware(\app\api\middleware\ApiAuth::class);
});
