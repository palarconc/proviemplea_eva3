<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/swagger.yaml', function () {
    return Response::file(base_path('swagger.yaml'), [
        'Content-Type' => 'application/yaml',
    ]);
});

Route::get('/documentacion', function () {
    return redirect('/swagger-ui.html');
});