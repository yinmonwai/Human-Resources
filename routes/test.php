<?php

use App\Livewire\Test;
use App\Livewire\TestThree;
use App\Livewire\TestTwo;
use Illuminate\Support\Facades\Route;


Route::get('/test_one' , Test::class);
Route::get('/test_two' , TestTwo::class);
Route::get('/test_three' , TestThree::class);
