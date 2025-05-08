<?php

use App\Livewire\Test;
use App\Livewire\TestTwo;
use Illuminate\Support\Facades\Route;


Route::get('/test' , Test::class);
Route::get('/test_two' , TestTwo::class);
