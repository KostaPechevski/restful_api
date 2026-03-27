<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PetitionController;
use App\Http\Controllers\AuthorController;

Route::apiResource('petitions', PetitionController::class);

Route::resource('authors', AuthorController::class)->only(['index', 'show']);
