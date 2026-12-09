<!-- <!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Accueil du centre</title>
</head>
<body>
   @include('menu') -->
  <!-- <h1>Centre Atlas</h1> -->
   <!-- <h1>{{ $nomCentre }}</h1>
<p>Notre centre est situé à {{ $ville }}.</p>
  <p>Bienvenue sur le site de notre centre de formation.</p>
  <h2>Nos activités</h2>
  <ul>
    <li>Formation en informatique</li>
    <li>Ateliers pratiques</li>
  </ul>
</body>
</html> -->


@extends('layouts.app')

@section('titre', 'Accueil')

@section('contenu')
    <h1>{{ $nomCentre }}</h1>
    <p>Notre centre est situé à {{ $ville }}.</p>
    <p>Bienvenue sur le site de notre centre de formation.</p>

    <h2>Nos activités</h2>
    <ul>
        <li>Formation en informatique</li>
        <li>Ateliers pratiques</li>
    </ul>
@endsection