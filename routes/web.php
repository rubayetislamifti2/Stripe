<?php

use App\Http\Controllers\StripeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MsgController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('stripe',[StripeController::class,'create'])->name('stripe');
Route::get('stripe/success',[StripeController::class,'stripeSuccess'])->name('stripe.success');
Route::get('stripe/cancel',[StripeController::class,'stripeCancel'])->name('stripe.cancel');


Route::get('stripe/payment/intent',[StripeController::class,'stripePaymentIntent'])->name('stripe.paymentIntent');

Route::get('connect/account',[StripeController::class,'connectAccount'])->name('connect.account');
Route::get('connect/stripe',[StripeController::class,'returnAccount'])->name('connect.stripe');
Route::get('connect/stripe/refresh',[StripeController::class,'refreshURL'])->name('connect.stripe.refresh');

Route::post('user',[MsgController::class,'store'])->name('user.store');
Route::post('login',[MsgController::class,'loginFunction'])->name('user.login');

Route::get('msg/{id}',[MsgController::class,'index'])->name('user.msg');
Route::post('msg/store',[MsgController::class,'msgStore'])->name('user.msg.store');
