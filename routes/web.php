<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaControllerATM;

Route::resource('categorias', CategoriaControllerATM::class);