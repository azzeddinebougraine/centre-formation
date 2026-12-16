@extends('layouts.app')

@section('titre', 'Nouvelle formation')

@section('contenu')

    <h1>Nouvelle formation</h1>

    @foreach ($errors->all() as $erreur)
        <p>{{ $erreur }}</p>
    @endforeach

    <form method="POST" action="{{ route('formations.store') }}">
        @csrf

        <p>Titre : <input name="titre" value="{{ old('titre') }}"></p>

        <p>Durée : <input name="duree" value="{{ old('duree') }}"></p>

        <p>Salle : <input name="salle" value="{{ old('salle') }}"></p>

        <button type="submit">Enregistrer</button>
    </form>

    <a href="{{ route('formations.index') }}">
        Retour au catalogue
    </a>

@endsection