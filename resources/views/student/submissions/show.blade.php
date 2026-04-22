@extends('layouts.app')

@section('title', 'Détail soumission')
@section('page_title', 'Détail de la soumission')
@section('page_note', 'Aperçu technique sans afficher les résultats de similarité.')

@section('content')
    <div class="grid cols-2">
        <div class="card stack">
            <h2>Informations générales</h2>
            <div class="meta">
                <span>Examen : {{ $submission->exam?->title ?? 'N/A' }}</span>
                <span>Étudiant : {{ $submission->student?->name ?? 'N/A' }}</span>
                <span>Statut : {{ $submission->status }}</span>
            </div>
            <p><strong>Archive :</strong> {{ $submission->original_filename }}</p>
            <p><strong>Chemin stocké :</strong> {{ $submission->zip_path }}</p>
            <p><strong>Date de dépôt :</strong> {{ optional($submission->submitted_at)->format('d/m/Y H:i') ?? '-' }}</p>
        </div>

        <div class="card stack">
            <h2>Empreintes enregistrées</h2>
            @if($submission->fingerprints->isEmpty())
                <div class="empty">Aucune empreinte calculée pour cette soumission.</div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Hash</th>
                                <th>Position</th>
                                <th>Fichier</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($submission->fingerprints->take(20) as $fingerprint)
                                <tr>
                                    <td>{{ $fingerprint->hash_value }}</td>
                                    <td>{{ $fingerprint->position ?? '-' }}</td>
                                    <td>{{ $fingerprint->source_file ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
