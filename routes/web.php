<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/bonjour', function () {
    return "bonjour et bienvenue dans le cours Laravel";
});

Route::get('/ville', function () {
    return "Notre contre se trouve a Rabat";
});

Route::get('/horaire', function () {
    return "les cours commencent a 9 heures";
});

// Route::get('/accueil', function () {
//     return view("accueil");
// });
//
// Route::get('/accueil', function () {
//     $nomCentre = 'Centre Atlas';
//     return view('accueil', ['nomCentre' => $nomCentre]);
// });
//
Route::get('/accueil', function () {
    $nomCentre = 'Centre Horizon';
    $villeCentre = 'Rabat';
    return view('accueil', [
        'nomCentre' => $nomCentre,
        'ville' => $villeCentre,
    ]);
});

Route::get('/contact', function () {
    $villeCentre = 'Rabat';
    return view('contact', ['villeCentre' => $villeCentre]);
});

Route::get('/formations', function () {
    return view('formations');
});