<?php
use think\facade\Route;

// ---------- API 用户端（应用内路由，相对路径） ----------
Route::get('index', 'index/index');
Route::post('auth/login', 'Auth/login');
Route::post('auth/refresh-token', 'Auth/refreshToken');
Route::post('companion/login', 'Auth/companionLogin');

Route::get('home', 'Home/index');
Route::get('service/categories', 'Home/categories');
Route::get('service/products', 'Home/products');
Route::get('service/products/:id', 'Home/productDetail');
Route::get('hospitals', 'Home/hospitals');
Route::get('hospitals/:id/departments', 'Home/departments');

// 需登录
Route::group(function () {
    Route::get('member/profile', 'Auth/profile');
    Route::post('orders/price', 'Order/price');
    Route::post('orders', 'Order/create');
    Route::get('orders', 'Order/lists');
    Route::get('orders/:orderNo', 'Order/detail');
    Route::post('orders/:orderNo/cancel', 'Order/cancel');
    Route::post('orders/:orderNo/confirm', 'Order/confirm');
    Route::post('orders/:orderNo/evaluate', 'Order/evaluate');
    Route::post('orders/:orderNo/pay', 'Order/pay');
    Route::post('refunds', 'Order/refund');
})->middleware(\app\api\middleware\ApiAuth::class);
