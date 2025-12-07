<?php

use App\Models\Purchase;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Purchase_Card;
use App\Http\Controllers\Purchase_Edit;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\PurchaseController;

Route::get('/', function () {
    return view('welcome');
});

//Route::post('/purchase', [PurchaseController::class, 'create']);
Route::get('/item', [ItemController::class, 'show']);
Route::get('/vendor', [VendorController::class, 'show']);

Route::get('/purchase', [PurchaseController::class, 'show']);
Route::resource('/purchase/card', Purchase_Card::class);
Route::resource('/purchase/edit', Purchase_Edit::class);
//Route::resource('/purchase/delete/{purchasedelete}', Purchase_Card::class);

