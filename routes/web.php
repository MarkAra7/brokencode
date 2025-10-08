<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommentController;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/test', function () {
//     // return view('welcome');

// });

// Route::get('/test', function (){
//     echo "<h1>test</h1>";
//     $name = "Renārs";
//     echo $name;
// });
Route::get('/test', function () {
    return view('test', ['variable' => "my variable text value"]);
});


Route::get('/comments', [CommentController::class, 'index']);
Route::get('/comments/create', [CommentController::class, 'create']);
Route::post('/comments', [CommentController::class, 'store']);
Route::get('/comments/{id}', [CommentController::class, 'show']);
Route::delete('/comments/{id}/delete', [CommentController::class, 'destroy']);

Route::get('/comments/{id}/edit', [CommentController::class, 'edit']);
Route::put('/comments/{id}/update', [CommentController::class, 'update']);
