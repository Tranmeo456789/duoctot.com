<?php
/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It's a breeze. Simply tell Laravel the URIs it should respond to
| and give it the controller to call when that URI is requested.
|
*/

Route::get('/_debugbar/assets/stylesheets', [
    'as' => 'debugbar-css',
    'uses' => '\Barryvdh\Debugbar\Controllers\AssetController@css'
]);

Route::get('/_debugbar/assets/javascript', [
    'as' => 'debugbar-js',
    'uses' => '\Barryvdh\Debugbar\Controllers\AssetController@js'
]);

Route::get('/_debugbar/open', [
    'as' => 'debugbar-open',
    'uses' => '\Barryvdh\Debugbar\Controllers\OpenController@handler'
]);
//Route::auth();

//Route::get('/home', 'HomeController@index')->name('home');
Route::post('/dang-ky', 'UserController@register')->name('user.register');
Route::post('/dang-nhap', 'UserController@login')->name('user.login');
Route::get('/dang-xuat', 'UserController@logout')->name('user.logout');
Route::get('/kiem-tra-email', 'UserController@isunique')->name('user.isunique');
// Route::group(['prefix' => 'laravel-filemanager','middleware' => ['check.login']], function () {
//     \UniSharp\LaravelFilemanager\Lfm::routes();
// });

Route::get('/refresh-csrf-token', function (\Illuminate\Http\Request $request) {
    return response()->json([
        'token' => csrf_token()
    ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
})->name('refresh.csrf');

Route::get('district/get-list', 'Shop\BackEnd\DistrictController@getListByParentID')->name('district.getListByParentID');
Route::get('ward/get-list', 'Shop\BackEnd\WardController@getListByParentID')->name('ward.getListByParentID');

include_once 'routes/shopApi.php';
include_once 'routes/shopBackEnd.php';
include_once 'routes/shopFrontEnd.php';