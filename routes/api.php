<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GroupController;


Route::post('groups/create', [GroupController::class, 'groupCreate']);
