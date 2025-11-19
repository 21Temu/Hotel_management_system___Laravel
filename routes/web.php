<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\GuestController;

Route::get('/', function(){ return redirect()->route('guests.index'); });

Route::resource('rooms', RoomController::class);
Route::resource('guests', GuestController::class);
