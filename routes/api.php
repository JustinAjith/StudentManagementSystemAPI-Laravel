<?php

Route::post('login', 'AuthController@login');

Route::middleware('auth:api')->group(function () {
    Route::group(['prefix'=> 'course'], function () {
        Route::get('get-all', 'CourseController@getAll');
        Route::post('create', 'CourseController@store');
        Route::patch('update/{id}', 'CourseController@update');
        Route::delete('delete/{id}', 'CourseController@destroy');
    });
});