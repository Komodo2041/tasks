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

Route::get("/tasks", 'App\Http\Controllers\TaskController@index')->name('task')->middleware('auth:sanctum');
Route::get("/showtask/{id}", 'App\Http\Controllers\TaskController@show')->middleware('auth:sanctum');
Route::get("/delete/{id}", 'App\Http\Controllers\TaskController@delete')->middleware('auth:sanctum');
 
Route::get("/addtask", 'App\Http\Controllers\TaskController@create')->middleware('auth:sanctum');
Route::post("/addtask", 'App\Http\Controllers\TaskController@create')->middleware('auth:sanctum');
Route::get("/edittask/{id}", 'App\Http\Controllers\TaskController@update')->middleware('auth:sanctum');
Route::post("/edittask/{id}", 'App\Http\Controllers\TaskController@update')->middleware('auth:sanctum');
Route::get("/observertask/{id}", 'App\Http\Controllers\TaskController@changeObserver')->middleware('auth:sanctum');
Route::post("/observertask/{id}", 'App\Http\Controllers\TaskController@changeObserver')->middleware('auth:sanctum'); 