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


Route::get('/',["as" => "inicio", "uses" => "UsersController@index"]);
	
Route::post('/login','LoginController@store');

Route::get('/logout','LoginController@logout');

Route::post('user','UsersController@store');

Route::resource('user', 'UsersController');

Route::group(['prefix' => 'admin', 'middleware' => 'admin'], function () {
    Route::get('user','AdminController@index');
    Route::get('create',["as" => "crearD", "uses" => "AdminController@create"]);
    Route::get('edit',["as" => "editarA", "uses" => "AdminController@edit"]);
    Route::post('store',["as" => "registroD", "uses" => "AdminController@store"]);
    Route::put('update/{id}',["as" => "cargarAdministrador", "uses" => "AdminController@update"]);
});

Route::group(['prefix' => 'student', 'middleware' => 'student'], function () {
  Route::get('user','StudentsController@index');
  Route::get('edit',["as" => "editarE", "uses" => "StudentsController@edit"]);
  Route::put('update/{id}',["as" => "cargarEstudiante", "uses" => "StudentsController@update"]);
});

Route::group(['prefix' => 'teacher', 'middleware' => 'teacher'], function () {
  Route::get('user','TeacherController@index');
    
  Route::get('edit',["as" => "editarD", "uses" => "TeacherController@edit"]);
  Route::put('update/{id}',["as" => "cargarDocente", "uses" => "TeacherController@update"]);
});

Route::get('password/email', 'Auth\PasswordController@getEmail');
Route::post('password/email', 'Auth\PasswordController@postEmail');

Route::get('password/reset/{token}', 'Auth\PasswordController@getReset');
Route::post('password/reset', 'Auth\PasswordController@postReset');
