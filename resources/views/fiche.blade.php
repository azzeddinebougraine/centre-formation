<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body> -->
    <!-- <h1>{{ $formation['titre'] }}</h1>
    <p>Durée : {{ $formation['duree'] }} heures</p>
    <p>Salle : {{ $formation['salle'] }}</p> -->
<!-- 
    <h1>{{ $formation['titre'] }}</h1>
<p>Durée : {{ $formation['duree'] }} heures</p>
<p>Salle : {{ $formation['salle'] }}</p>
<a href="/formations">Retour au catalogue</a>

</body>
</html> -->

@extends('layouts.app')

@section('titre', $formation['titre'])

@section('contenu')
    <h1>{{ $formation['titre'] }}</h1>
    <p>Durée : {{ $formation['duree'] }} heures</p>
    @if ($formation['duree'] <= 10)
        <p>Formation courte</p>
    @endif
    <p>Salle : {{ $formation['salle'] }}</p>
    <!-- <a href="/formations">Retour au catalogue</a> -->
     <a href="{{ route('formations.index') }}">
        Retour au catalogue
    </a>
@endsection