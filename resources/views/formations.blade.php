<!-- <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nos formations</title>
</head>
<body>
    @include('menu') -->
<!-- <ul>
  <li>Initiation à l'informatique</li>
  <li>Développement web avec PHP</li>
  <li>Découverte de Laravel</li>
</ul> -->

<!-- <ul>
    @foreach ($formations as $formation)
        <li>{{ $formation['titre'] }} - {{ $formation['duree'] }} heures</li>
    @endforeach
</ul> -->

<!-- <ul>
    @foreach ($formations as $formation)
        <li>{{ $formation['titre'] }} — {{ $formation['duree'] }} heures — Salle {{ $formation['salle'] }}</li>
    @endforeach
</ul> -->
<!-- 
<ul>
    @foreach ($formations as $id => $formation)
        <li>
            <a href="/formations/{{ $id }}">
                {{ $formation['titre'] }}
            </a>
            - {{ $formation['duree'] }} heures
        </li>
    @endforeach
</ul>
</body>
</html> -->
@extends('layouts.app')

@section('titre', 'Catalogue des formations')

@section('contenu')

    <h1>Catalogue des formations</h1>

    <a href="{{ route('formations.create') }}">
        Nouvelle formation
    </a>

    <ul>
        {{-- @forelse ($formations as $id => $formation) --}}
        @foreach ($formations as $formation)
            <li>
                {{-- <a href="/formations/{{ $id }}">
                    {{ $formation['titre'] }}
                </a> --}}
                {{-- <a href="{{ route('formations.show', $id) }}">
                    {{ $formation['titre'] }}
                </a>
                {{ $formation['duree'] }} heures --}}
                <a href="{{ route('formations.show', $formation->id) }}">
                    {{ $formation->titre }}
                </a>
            </li>
        @endforeach
        {{-- @empty
            <li>Aucune formation pour le moment.</li>
        @endforelse --}}
    </ul>

@endsection