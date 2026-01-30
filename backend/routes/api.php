<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\KaryawanController;
// use Laravel\Sanctum\Sanctum\Http\Controllers\CsrfCookieController;
// use Laravel\Sanctum\Sanctum;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::post('/login', [LoginController::class, 'store']);
// Route::post('/logout', [LoginController::class, 'destroy']);
Route::middleware('auth:sanctum')->post('/logout', [LoginController::class, 'destroy']);

Route::middleware('auth:sanctum')->get('/me', function (Request $request) {
    // dd([
    //     'authorization_header' => $request->header('Authorization'),
    //     'auth_check' => auth()->check(),
    //     'user' => auth()->user(),
    // ]);
    return response()->json($request->user());
});
// Route::middleware('auth:sanctum')->post('/logout', [LoginController::class, 'logout']);
// Route::middleware('auth:sanctum')->get('/absensi', function (Request $request) {
//     return $request->user();
// });

Route::middleware('auth:sanctum')->get('/absensi', [KaryawanController::class, 'index']);