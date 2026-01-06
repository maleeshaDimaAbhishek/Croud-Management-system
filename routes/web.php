<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendeeController;

Route::resource('attendees', AttendeeController::class);
Route::get('/', function () {
    return view('welcome');
});
