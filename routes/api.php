<?php

use App\Http\Controllers\MenuItemController;
use Illuminate\Support\Facades\Route;

Route::get('/menu-items', [MenuItemController::class, 'index']);