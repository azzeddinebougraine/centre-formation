<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function accueil()
    {
        return view('accueil', [
            'nomCentre' => 'Centre Horizon',
            'ville' => 'Rabat',
        ]);
    }

    public function contact()
    {
        return view('contact', ['villeCentre' => 'Rabat']);
    }
}