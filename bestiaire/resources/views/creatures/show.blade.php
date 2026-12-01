@extends('layouts.app')

@section('title', $creature->nom)

@section('content')
    <article class="carte">
        <h1>{{ $creature->nom }} <span class="badge badge-{{ strtolower($creature->type) }}">{{ $creature->type }}</span></h1>

        <table>
            <tr>
                <th>Points de vie</th>
                <td>{{ $creature->points_de_vie }}</td>
            </tr>
            <tr>
                <th>Attaque</th>
                <td>{{ $creature->attaque }}</td>
            </tr>
            <tr>
                <th>Description</th>
                <td>{{ $creature->description }}</td>
            </tr>
        </table>

        <div class="actions">
            <a class="bouton bouton-secondaire" href="{{ route('creatures.index') }}">Retour à la liste</a>
            <a class="bouton" href="{{ route('creatures.edit', $creature) }}">Modifier</a>
            <form method="POST" action="{{ route('creatures.destroy', $creature) }}"
                  onsubmit="return confirm('Vraiment supprimer {{ $creature->nom }} ?')">
                @csrf
                @method('DELETE')
                <button class="bouton bouton-danger" type="submit">Supprimer</button>
            </form>
        </div>
    </article>
@endsection
