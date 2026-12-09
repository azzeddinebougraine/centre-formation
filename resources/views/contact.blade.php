<!-- <!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Accueil du centre</title>
</head>
<body> -->
     <!-- @include('menu')
<h1>Contact</h1>
    <p>Pour nous contacter, veuillez utiliser les informations suivantes :</p>
    <ul>
        <li>Email : contact@example.com</li>
        <li>Téléphone : +212 6 00 00 00 00</li>
        <li>Adresse : 123 Rue de la Paix, Rabat, Maroc</li>
        <li>Ville : {{ $villeCentre }}</li>
    </ul> -->
<!-- </body>
</html> -->

@extends('layouts.app')

@section('titre', 'Contact')

@section('contenu')
    <h1>Contact</h1>
    <p>Pour nous contacter, veuillez utiliser les informations suivantes :</p>
    <ul>
        <li>Email : contact@example.com</li>
        <li>Téléphone : +212 6 00 00 00 00</li>
        <li>Adresse : 123 Rue de la Paix, Rabat, Maroc</li>
        <li>Ville : {{ $villeCentre }}</li>
    </ul>
@endsection