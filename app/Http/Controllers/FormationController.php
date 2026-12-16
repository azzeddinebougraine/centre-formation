<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use Illuminate\Http\Request;

class FormationController extends Controller
{
    // private function catalogue(): array
    // {
    //     return [
    //         1 => ['titre' => 'Initiation à l\'informatique', 'duree' => 8, 'salle' => 'A1'],
    //         2 => ['titre' => 'Développement web avec PHP', 'duree' => 16, 'salle' => 'B2'],
    //         3 => ['titre' => 'Découverte de Laravel', 'duree' => 12, 'salle' => 'C1'],
    //         4 => ['titre' => 'Excel pour débutants', 'duree' => 10, 'salle' => 'B3'],
    //     ];
    // }

    // public function index()
    // {
    //     return view('formations', ['formations' => $this->catalogue()]);
    // }

    // public function show(string $id)
    // {
    //     $formations = $this->catalogue();
    //
    //     if (!isset($formations[$id])) {
    //         abort(404);
    //     }
    //
    //     return view('fiche', [
    //         'formation' => $formations[$id],
    //     ]);
    // }

    public function index()
    {
        return view('formations', [
            'formations' => Formation::all()
        ]);
    }

    public function show(string $id)
    {
        $formation = Formation::findOrFail($id);

        return view('fiche', [
            'formation' => $formation
        ]);
    }

    public function create()
    {
        return view('creer');
    }

    public function store(Request $request)
    {
        $donnees = $request->validate([
            'titre' => 'required|string|max:255',
            'duree' => 'required|integer|min:1',
            'salle' => 'required|string|max:10'
        ]);

        Formation::create($donnees);

        return redirect()->route('formations.index');
    }
}