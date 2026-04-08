<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConversationController;

Route::get('/', function () {
    return view('chat');
});

Route::get('/conversations', [ConversationController::class, 'index']);
Route::post('/conversations/store', [ConversationController::class, 'store']);
Route::post('/conversations/clear', [ConversationController::class, 'clear']);