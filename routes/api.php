<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Login, logout, registro, reset de contraseña y 2FA: Fortify en /api/auth/*

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', fn (Request $request) => $request->user());
});
