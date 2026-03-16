<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('login', function(){
    return view('login');
}); 

// Route parameters for placeholder {id}
Route::get('/hello/{name}', function ($name) {
return 'How are you, ' . $name . '!';
});

// Multi-segment wilcards
Route::get('/posts/{post}/comments/{coment}', function ($postId, $commentId) {
return 'Post ID: ' . $postId . ', comment ID: ' . $commentId;
});


