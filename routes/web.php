<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TentantController;
use App\Http\Controllers\ListController;


Route::middleware('guest')->group(function(){
Route::get('signup',[AuthenticationController::class,'signup'])->name('signup');
Route::post('create_user',[AuthenticationController::class,'create_user'])->name('create_user');
Route::post('signin',[AuthenticationController::class,'signin'])->name('signin');
Route::get('login',[AuthenticationController::class,'login'])->name('login');


Route::get('/', function () {
    return redirect()->route('login');
}); 
});

Route::middleware('auth')->group(function(){


Route::get('/', function () {
    return view('index');
});

Route::get('/create_room',[RoomController::class,'create_room'])->name('create_room');
Route::post('create_ro',[RoomController::class,'create_ro'])->name('create_ro');
Route::get('/show_room',[RoomController::class,'show_room'])->name('show_room');
Route::delete('delete_room/{id}', [RoomController::class, 'destroy'])->name('delete_room');
Route::get('update_room/{id}', [RoomController::class, 'update_room'])->name('update_room');
Route::put('create_ro/{id}',[RoomController::class,'update'])->name('create_ro.update');

Route::get('/create_tentant',[TentantController::class,'create_tentant'])->name('create_tentant');
Route::post('create_tent',[TentantController::class,'create_tent'])->name('create_tent');
Route::get('/show_tentant',[TentantController::class,'show_tentant'])->name('show_tentant');
Route::delete('delete_tentant/{id}', [TentantController::class, 'destroy'])->name('delete_tentant');
Route::get('update_tentant/{id}', [TentantController::class, 'update_tentant'])->name('update_tentant');
Route::put('create_tent/{id}',[TentantController::class,'update'])->name('create_tent.update');

Route::get('/show_list',[ListController::class,'show_list'])->name('show_list');


});
