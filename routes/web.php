<?php

use App\Http\Controllers\HouseController;
use App\Http\Controllers\HouseRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layouts.home');
});

// Show all houses to users
Route::get('/explore', [HouseController::class, 'explore'])->name('houses.explore');

// Show one house detail
Route::get('/houses/{id}/view', [HouseController::class, 'showPublic'])->name('houses.showPublic');

// Huse request message.
Route::post('/houses/{id}/request', [App\Http\Controllers\HouseRequestController::class, 'store'])
    ->name('houses.request');
Route::post('/contact/request', [HouseRequestController::class, 'store'])->name('contact.request');


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', [HouseController::class, 'home'])->name('admin.home');

   
   Route::get('/house', [HouseController::class, 'index'])->name('house');

    Route::get('/request', function () {
        return view('admin.request');
    })->name('request');
    Route::get('/admin/requests', [HouseController::class, 'showRequests'])->name('admin.requests');


     Route::get('/add-house', [HouseController::class, 'create'])->name('houses.create');
    Route::post('/add-house', [HouseController::class, 'store'])->name('houses.store');
    Route::get('/house/{house}/edit', [HouseController::class, 'edit'])->name('houses.edit');
Route::delete('/house/{house}', [HouseController::class, 'destroy'])->name('houses.destroy');

Route::put('/houses/{id}', [HouseController::class, 'update'])->name('houses.update');
Route::delete('/admin/requests/{id}', [HouseRequestController::class, 'destroy'])
    ->name('admin.requests.destroy');
   
});
