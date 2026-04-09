<?php

Route::post('login', 'AuthController@login');

Route::middleware('auth:api')->group(function () {
    Route::get('test', function () {
        return 'AK';
    });
});