<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (){
    //Rotas publicas
    Route::post('/acessar', [AuthController::class, 'login']);
    Route::post('/registrar', [AuthController::class, 'register']);

    //Rotas protegidas
    Route::middleware('auth.simulate')->group(function(){
        Route::get('/listagemUsuarios', [UserController::class, 'index']);
    });
});