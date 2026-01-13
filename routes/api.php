<?php

use App\CRM\Properties\Controllers\AvailablePropertiesController;
use Illuminate\Support\Facades\Route;

Route::get('/properties/available-for-operations', [AvailablePropertiesController::class, 'index'])->middleware('auth:sanctum');
