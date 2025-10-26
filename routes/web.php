<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::get('/about', function () {
    return view('About.Index', ["name" => "Sanket"]);
})->name('about');

Route::get('teas', function () {
    $teas = [
        ["name" => "Masala Chai", "price" => 100, "id" => 1],
        ["name" => "Ginger Chai", "price" => 150, "id" => 2],
        ["name" => "Assam Chai", "price" => 200, "id" => 3],
    ];

    return view('teas.index', ['teas' => $teas]);
});

Route::get('teas/{id}', function ($id) {
    $teas = [
        ["name" => "Masala Chai", "price" => 100, "id" => 1],
        ["name" => "Ginger Chai", "price" => 150, "id" => 2],
        ["name" => "Assam Chai", "price" => 200, "id" => 3],
    ];

    return view('teas.teadetail', ['tea' => $teas[$id - 1]]);
});


Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
