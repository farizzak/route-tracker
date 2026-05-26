<?php

use App\Http\Controllers\RouteTrackerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [RouteTrackerController::class, 'index'])->name('route-tracker.index');
Route::post('/routes', [RouteTrackerController::class, 'store'])->name('route-tracker.store');
