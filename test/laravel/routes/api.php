<?php

use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\DomainController;
use Illuminate\Support\Facades\Route;


Route::apiResource('customer', CustomerController::class);
Route::apiResource('domain', DomainController::class);