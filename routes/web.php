<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/example2/{id}', [App\Http\Controllers\ExampleController::class,'index']);

Route::get('/users',[
	App\Http\Controllers\UserController::class,'index'
]);

Route::get('/posts',[
	App\Http\Controllers\PostController::class,'index'
]);

Route::resource('posts', App\Http\Controllers\PostController::class);

Route::get('/ganjil/{number}', function ($number) {
	if ($number % 2 == 0) {
		dd("$number adalah bilangan genap");
	} else {
		dd("$number adalah bilangan ganjil");
	}
});

Route::get('/newposts',[
	App\Http\Controllers\PostnewController::class,'index'
]);

Route::get('/newposts/create',[
	App\Http\Controllers\PostnewController::class,'create'
]);

Route::get('/newposts/{id}',[
	App\Http\Controllers\PostnewController::class,'show'
]);

Route::get('/newposts/{id}/update',[
	App\Http\Controllers\PostnewController::class,'update'
]);

Route::get('/newposts/{id}/delete',[
	App\Http\Controllers\PostnewController::class,'destroy'
]);