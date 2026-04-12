<?php

Route::post('login', 'AuthController@login');

Route::middleware('auth:api')->group(function () {
    Route::group(['prefix'=> 'course'], function () {
        Route::get('get-all', 'CourseController@getAll');
        Route::post('create', 'CourseController@store');
        Route::patch('update/{id}', 'CourseController@update');
        Route::delete('delete/{id}', 'CourseController@destroy');
    });

    Route::group(['prefix'=> 'cohort'], function () {
        Route::get('get-all', 'CohortController@getAllCohorts');
        Route::post('create', 'CohortController@store');
        Route::patch('update/{id}', 'CohortController@update');
        Route::delete('delete/{id}', 'CohortController@destroy');
    });
});