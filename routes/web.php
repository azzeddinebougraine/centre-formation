<?php

use App\Http\Controllers\FormationController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// $formations = [
//     1 => [
//         'titre' => 'Initiation à l\'informatique',
//         'duree' => 8,
//         'salle' => 'A1',
//     ],
//     2 => [
//         'titre' => 'Développement web avec PHP',
//         'duree' => 16,
//         'salle' => 'B2',
//     ],
//     3 => [
//         'titre' => 'Découverte de Laravel',
//         'duree' => 12,
//         'salle' => 'C1',
//     ],
// ];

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

// Route::get('/accueil', function () {
//     $nomCentre = 'Centre Atlas';
//     return view('accueil', ['nomCentre' => $nomCentre]);
// });

// Route::get('/accueil', function () {
//     $nomCentre = 'Centre Horizon';
//     $villeCentre = 'Rabat';
//     return view('accueil', [
//         'nomCentre' => $nomCentre,
//         'ville' => $villeCentre,
//     ]);
// });

// Route::get('/contact', function () {
//     $villeCentre = 'Rabat';
//     return view('contact', ['villeCentre' => $villeCentre]);
// });

// Route::get('/accueil', [PageController::class, 'accueil']);
// Route::get('/contact', [PageController::class, 'contact']);

Route::get('/accueil', [PageController::class, 'accueil'])
    ->name('accueil');
Route::get('/contact', [PageController::class, 'contact'])
    ->name('contact');

// Route::get('/formations', function () {
//     return view('formations');
// });

// Route::get('/formations', function () {
//     $formations = [
//         1 => ['titre' => 'Initiation à l\'informatique', 'duree' => 8, 'salle' => 'A1'],
//         2 => ['titre' => 'Développement web avec PHP', 'duree' => 16, 'salle' => 'B2'],
//         3 => ['titre' => 'Découverte de Laravel', 'duree' => 12, 'salle' => 'C1'],
//     ];
//     return view('formations', ['formations' => $formations]);
// });

// Route::get('/formations/{id}', function (string $id) {
//     return 'Vous consultez la formation numéro ' . $id;
// })->whereNumber('id');

// Route::get('/formations', function () use ($formations) {
//     return view('formations', ['formations' => $formations]);
// });

// Ancienne route de fiche (closure), remplacée par le contrôleur
// Route::get('/formations/{id}', function (string $id) use ($formations) {
//     if (!isset($formations[$id])) {
//         abort(404);
//     }
//     $formation = $formations[$id];
//     return view('fiche', ['formation' => $formation]);
// })->whereNumber('id');


// Route::get('/formations', [FormationController::class, 'index']);
// Route::get('/formations/{id}', [FormationController::class, 'show'])->whereNumber('id');

// Route::get('/formations', [FormationController::class, 'index'])
//     ->name('formations.index');
// Route::get('/formations/{id}', [FormationController::class, 'show'])
//     ->whereNumber('id')
//     ->name('formations.show');
Route::get('/catalogue', [FormationController::class, 'index'])
    ->name('formations.index');

Route::get('/formations/creer', [FormationController::class, 'create'])
    ->name('formations.create');

Route::post('/formations', [FormationController::class, 'store'])
    ->name('formations.store');

Route::get('/formations/{id}', [FormationController::class, 'show'])
    ->whereNumber('id')
    ->name('formations.show');