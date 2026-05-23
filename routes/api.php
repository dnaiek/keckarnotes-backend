<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\NoteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProfileController;

// Rutas Públicas (Cualquiera puede acceder para registrarse o loguearse)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rutas Protegidas (Solo accesibles si envías un Bearer Token válido en la cabecera)
Route::middleware('auth:sanctum')->group(function () {
    
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::patch('/notes/{note}/toggle-priority', [NoteController::class, 'togglePriority']);
    Route::post('/notes/{id}/restore', [NoteController::class, 'restore']);
    Route::delete('/notes/{id}/force-delete', [NoteController::class, 'forceDelete']);
    Route::apiResource('/notes', NoteController::class);

    // Ruta crítica de cuenta corporativa
    Route::delete('/profile/destroy', [ProfileController::class, 'destroyAccount']);
    // Movemos nuestro recurso de notas aquí adentro para protegerlo
    Route::apiResource('notes', NoteController::class);
});