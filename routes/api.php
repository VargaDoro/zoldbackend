<?php

use App\Http\Controllers\BejegyzesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/bejegyzes', [BejegyzesController::class, 'index']);
Route::get('/bejegyzesek/osztaly_id', [BejegyzesController::class, 'show']);
Route::post('/bejegyzes', [BejegyzesController::class, 'update']);
