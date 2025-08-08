<?php

use App\Http\Controllers\MessageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WhatsappController;

// Rota para exibir o formulário
Route::get('/', [MessageController::class, 'index'])->name('messages.index');


Route::post('/send-whatsapp', [WhatsappController::class, 'sendMessage'])->name('send.whatsapp');


// Rota para processar o envio
Route::post('/send', [MessageController::class, 'send'])->name('messages.send');
// Rota para testar a conexão com o banco de dados
Route::get('/db/test', [App\Console\Commands\TestDbConnection::class, 'handle'])->name('db.test');