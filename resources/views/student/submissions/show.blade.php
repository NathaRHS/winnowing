@extends('layouts.app')

@section('title', 'Detail soumission')
@section('page_title', 'Detail de la soumission')
@section('page_note', 'Apercu technique avec suppression rapide.')

@section('content')
    <div class="actions" style="margin-bottom: 18px;">
        <a class="btn btn-secondary" href="{{ route('student.submissions.index') }}">Retour aux soumissions</a>
        <form action="{{ route('student.submissions.destroy', $submission) }}" method="POST" onsubmit="return confirm('Supprimer cette soumission ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-secondary">Supprimer</button>
        </form>
    </div>

    <div class="grid cols-2">
        <div class="card stack">
            <h2>Informations generales</h2>
            <div class="meta">
                <span>Examen : {{ $submission->exam?->title ?? 'N/A' }}</span>
                <span>Etudiant : {{ $submission->student?->name ?? 'N/A' }}</span>
                <span>Statut : {{ $submission->status }}</span>
            </div>
            <p><strong>Archive :</strong> {{ $submission->original_filename }}</p>
            <p><strong>Chemin stocke :</strong> {{ $submission->zip_path }}</p>
            <p><strong>Date de depot :</strong> {{ optional($submission->submitted_at)->format('d/m/Y H:i') ?? '-' }}</p>
        </div>

        <div class="card stack">
            <h2>Empreintes enregistrees</h2>
            @if($submission->fingerprints->isEmpty())
                <div class="empty">Aucune empreinte calculee pour cette soumission.</div>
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
