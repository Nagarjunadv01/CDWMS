<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::any('test', 'App\Http\Controllers\Home@test');
Route::any('test2', 'App\Http\Controllers\Home@test2');
Route::any('testad/{id}', 'App\Http\Controllers\Home@test3')->name('testad');

Route::any('apitest2/{id}', 'App\Http\Controllers\User@apitest2')->name('apitest2');
Route::any('apitest/{id}', 'App\Http\Controllers\Home@apitest')->name('apitest');

Route::any('otp/store/{id}', 'App\Http\Controllers\Home@generate')->name('otp.store');
// Route::any('otp/store', 'App\Http\Controllers\otpC@generate')->name('otp.store');
// Route::post('forgotpasswordstore', 'App\Http\Controllers\Home@forgotpasswordstore')->name('forgot-password.api');
Route::get('approvals/memberstatus/{id}/{row}','App\Http\Controllers\Admin\ApprovalsController@statusapprovals')->name('adminapprovals.memberstatus');
Route::any('location/all', 'App\Http\Controllers\Api\ApiController@listlocations');
Route::any('pick/all', 'App\Http\Controllers\Api\ApiController@listpicks');
Route::any('dump/all', 'App\Http\Controllers\Api\ApiController@listdumps');
