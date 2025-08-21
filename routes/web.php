<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

 

Route::get("/", 'App\Http\Controllers\LoginController@login')->name('login');
Route::post("/", 'App\Http\Controllers\LoginController@login');
Route::get("/register", 'App\Http\Controllers\LoginController@register');
Route::post("/register", 'App\Http\Controllers\LoginController@register');
Route::get("/logout", 'App\Http\Controllers\LoginController@logout');
 
Route::middleware('auth:sanctum')->group(function() {
    Route::get("/tasks", 'App\Http\Controllers\TaskController@index')->name('task');
    Route::get("/showtask/{id}", 'App\Http\Controllers\TaskController@show');
    Route::get("/delete/{id}", 'App\Http\Controllers\TaskController@delete');    
    Route::match(["get", "post"], "/addtask", 'App\Http\Controllers\TaskController@create');
    Route::match(["get", "post"], "/edittask/{id}", 'App\Http\Controllers\TaskController@update');
    Route::match(["get", "post"], "/observertask/{id}", 'App\Http\Controllers\TaskController@changeObserver');
 
});

 