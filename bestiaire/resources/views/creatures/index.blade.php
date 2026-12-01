@extends('layouts.app')

@section('title', 'Créatures')
@section('content')
    <h1>Les créatures ({{ $creatures->count() }})</h1>
    <div class="grille">
        @forelse ($creatures as $creature)
            <article class="carte">
                <h2>
                    <a href="{{ route('creatures.show', $creature) }}">{{ $creature->nom }}</a>
                </h2>
                <p>{{ $creature->description }}</p>
                <span class="badge badge--{{ strtolower($creature->type) }}">{{ $creature->type }}</span>
                <p class="stats"> PV : {{ $creature->pv }} | Attaque : {{ $creature->attaque }} </p>
            </article>
        @empty
            <p>Aucune créature pour le moment.</p>
        @endforelse
    </div>
@endsection
    