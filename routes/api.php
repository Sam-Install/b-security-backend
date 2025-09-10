<?php

use App\Http\Controllers\admin\DashboardControllerr;
use App\Http\Controllers\admin\ServiceController;
use App\Http\Controllers\admin\TempImageController;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\front\ContactController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



Route::post('authenticate', [AuthenticationController::class, 'authenticate']);
 Route::get('services', [ServiceController::class, 'index']);
Route::get('services/{id}', [ServiceController::class, 'show']);

  Route::put('services/{id}', [ServiceController::class, 'update']);
  
  Route::delete('services/{id}', [ServiceController::class, 'destroy']);




 Route::post('services', [ServiceController::class, 'store']); 

//Route::get('/user', function (Request $request) {
  //  return $request->user();
//})->middleware('auth:sanctum');


Route::group(['middleware' => ['auth:sanctum']],function(){

  Route::get('dashboard', [DashboardControllerr::class, 'index']);
  Route::get('logout', [AuthenticationController::class,'logout']);




});




  Route::post('temp-images', [TempImageController::class, 'store']);
  Route::post('contact', [ContactController::class, 'store']);
      