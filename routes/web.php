<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('form');
});

Route::post('/generate', function (Request $request) {
    $data = $request->only(['client_name', 'project_description', 'price']);
    return view('contract', $data);
});