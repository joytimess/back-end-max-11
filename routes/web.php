<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

Route::get('/', function () {
    return redirect('/admin/login');
});

Route::get('/login', function  (){
    return redirect('/admin/login');
})->name('login');

Route::get('/storage/{filename}', function($filename){
    $path = storage_path('app/public/' . $filename);

    if (!file_exists($path)) {
        abort(404);
    }

    $file = file_get_contents($path);

    return Response::make($file, 200, [
        'Content-Type' => mime_content_type($path),
        'Access-Control-Allow-Origin' => '*',
        'Access-Control-Allow-Methods' => 'GET, OPTIONS',
    ]);
});