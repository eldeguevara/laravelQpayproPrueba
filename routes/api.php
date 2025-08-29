<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DonacionesController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::controller(DonacionesController::class)->group(function (){

    Route::post('/donaciones/save/form', 'postSaveDonaciones');

    Route::post('/donaciones/list/filter', 'getListFilterDonaciones');

    Route::get('/donaciones/update/status/{id}', 'updateStateDonaciones');

});

// Route::middleware('auth:sanctum')->controller(DonacionesController::class)->group(function (){

//     Route::post('/donaciones/list/filter', 'getListFilterDonaciones');

// });

// Route::get('/hola', function () {
//     return response()->json(array('message' => ''), 200);
// });
