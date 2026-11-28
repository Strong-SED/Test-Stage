<?php

use App\Http\Controllers\Api\ArticleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::apiResource('articles', ArticleController::class);


Route::get('articles' , [ArticleController::class , "index"]);
Route::get('articles/{id}' , [ArticleController::class , "show"]);
Route::post('articles/create' , [ArticleController::class , "store"]);
Route::put('articles/update/{id}' , [ArticleController::class , "update"]);
Route::delete('articles/delete/{id}' , [ArticleController::class , "destroy"]);







