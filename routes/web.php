<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//Admin

Route::get('/dashboard',[DashboardController::class,'index'])
->name('dashboard.index');
Route::get('/events', [EventController::class, 'index'])
->name('events.index');
Route::get('/event/create', [EventController::class, 'create'])
->name('events.create');
Route::post('/event/store', [EventController::class, 'store'])
->name('events.store');
Route::get('/event/edit/{id}', [EventController::class, 'edit'])
->name('events.edit');
Route::put('/event/update/{id}', [EventController::class, 'update'])
->name('events.update');



