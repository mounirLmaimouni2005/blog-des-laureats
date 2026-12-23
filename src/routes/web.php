<?php

use App\Http\Controllers\HelloWorldController;
use App\Http\Controllers\SommeController;
use App\Http\Controllers\somme2controller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});



Route::get('/hello', [HelloWorldController::class, 'index'])
    ->name('hello');


    Route::get('/somme/{x}/{y}' , [SommeController::class , 'calcul']);