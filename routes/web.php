<?php



Route::get('/', function () {
    return view('welcome');
});

Route::get('/simulador-chat', function () {
    return view('chat');
});
