<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dc-2', function (){
    return view('fontend.stu.dc_2');
})->name('stu.decode_2');
