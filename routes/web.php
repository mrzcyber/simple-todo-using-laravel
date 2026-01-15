<?php

use App\Http\Controllers\home\main;
use App\Http\Controllers\todo\maintodo;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/home',function(){
//     return view('home.page');
// });
 
   

    // Route::get('/todo',function(){
    //     return view('todo.app');
    // });

// route for controler
    Route::get('/main',[main::class,'index']);
    Route::get('/',[maintodo::class,'index'])->name('todo');
    Route::get('/todo',[maintodo::class,'index'])->name('todo');
    Route::post('/todo',[maintodo::class,'store'])->name('todo.post');
    Route::put('/todo/{id}',[maintodo::class,'update'])->name('todo.update');
    Route::delete('/todo/{id}',[maintodo::class,'destroy'])->name('todo.delete');