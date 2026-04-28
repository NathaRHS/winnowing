@extends('layouts.app')

@section('title', 'Detail soumission')
@section('page_title', 'Soumission ' . $submission->original_filename)
@section('page_note', 'Vue professeur technique avec suppression rapide.')

@section('content')
    <div class="actions" style="margin-bottom: 18px;">
        <a class="btn btn-secondary" href="{{ route('teacher.exams.submissions.index', $submission->exam_id) }}">Retour aux soumissions</a>
        <form action="{{ route('teacher.submissions.destroy', $submission) }}" method="POST" onsubmit="return confirm('Supprimer cette soumission ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-secondary">Supprimer</button>
        </form>
    </div>

    <div class="grid cols-2">
        <div class="card stack">
            <h2>Informations</h2>
            <p><strong>Etudiant :</strong> {{ $submission->student?->name ?? 'N/A' }}</p>
            <p><strong>Examen :</strong> {{ $submission->exam?->title ?? 'N/A' }}</p>
            <p><strong>Fichier :</strong> {{ $submission->original_filename }}</p>
            <p><strong>Statut :</strong> {{ $submission->status }}</p>
            <p><strong>Bloom filter :</strong> {{ is_array($submission->bloom_filter) ? count($submission->bloom_filter) . ' elements' : 'Non calcule' }}</p>
            @if($submission->analysis_error)
                <p><strong>Erreur :</strong> {{ $submission->analysis_error }}</p>
            @endif
        </div>

        <div class="card stack">
            <h2>Empreintes</h2>
            @if($submission->fingerprints->isEmpty())
                <div class="empty">Aucune empreinte disponible.</div>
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
                            @foreach($submission->fingerprints->take(25) as $fingerprint)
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
