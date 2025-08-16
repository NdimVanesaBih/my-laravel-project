<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

Route::get('/', function () {
    return view('welcome');
});
Route::prefix('TodoController')->group(function(){
Route::get('show-TodoList',[TodoController::class, 'showLogin'])->name('TodoController.login.create');
Route::get('show-Index',[TodoController::class,'showCreate'])->name('TodoController.index.create');
});
