<?php

use App\Http\Controllers\IncidentController;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Auth::routes();

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/incidents', [IncidentController::class, 'index'])
    ->name('incidents.index')
    ->middleware('auth');
    
Route::get('/pincode-lookup/{pincode}', [App\Http\Controllers\pincodeLookupController::class, 'index'])->name('pincode-lookup');

Route::resource('incidents', IncidentController::class)->middleware('auth');
