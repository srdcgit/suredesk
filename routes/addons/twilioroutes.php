<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/addon/twilio_sms/settings',[App\Http\Controllers\Addons\TwilioSmsController::class,'createSettings']);
Route::post('/addon/twilio_sms/settings',[App\Http\Controllers\Addons\TwilioSmsController::class,'storeSettings'])->name('storeSettings');