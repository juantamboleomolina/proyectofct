<?php

use App\Http\Controllers\ChatbotController;

Route::post('/chat', [ChatbotController::class, 'handleMessage'])->name('chat.message');

Route::get('/simulador-chat', function () {
    return view('chat');
});
