<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about.index', ["title" => "About Us"]);
});

Route::get('/products', function () {

    $products = [
        ["name" => "iPhone 16", "price"=> 240, "id"=> 1],
        ["name" => "Ausu Tuf 15", "price"=> 150, "id"=> 2],
        ["name" => "Earphone 12", "price"=> 300, "id"=> 3],
    ];
    return view('products.index', ["products" => $products]);
});

Route::get('/product/{id}', function ($id) {

    $products = [
        ["name" => "iPhone 16", "price"=> 240, "id"=> 1],
        ["name" => "Ausu Tuf 15", "price"=> 150, "id"=> 2],
        ["name" => "Earphone 12", "price"=> 300, "id"=> 3],
    ];
    return view('products.productdetails', ["product" => $products[$id - 1]]);
});