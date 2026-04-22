@extends('layouts.app')

@section('title', $exam->title)
@section('page_title', $exam->title)
@section('page_note', 'Détail de l’examen côté étudiant, avec formulaire de dépôt préparé.')

@section('content')
    <div class="grid cols-2">
        <div class="card stack">
            <div>
                <h2>Informations</h2>
                <p class="muted">{{ $exam->description ?: 'Aucune description fournie.' }}</p>
            </div>
            <div class="meta">
                <span>Professeur : {{ $exam->teacher?->name ?? 'N/A' }}</span>
                <span>Date limite : {{ optional($exam->deadline_at)->format('d/m/Y H:i') ?? 'Non définie' }}</span>
                <span>Statut : {{ $exam->status }}</span>
            </div>
            <div>
                <h3>Extensions autorisées</h3>
                <p>{{ $exam->allowedExtensions->pluck('extension')->join(', ') ?: 'Aucune extension définie' }}</p>
            </div>
            <div>
                <h3>Fichiers exclus</h3>
                <p>{{ $exam->excludedFiles->pluck('filename')->join(', ') ?: 'Aucun fichier exclu' }}</p>
            </div>
        </div>

        <div class="card stack">
            <div>
                <h2>Déposer un projet ZIP</h2>
                <p class="muted">Le formulaire est prêt côté interface. L’action d’upload sera branchée à l’étape suivante.</p>
            </div>
            <form class="stack">
                <div class="form-group">
                    <label>Archive ZIP</label>
                    <input type="file" disabled>
                </div>
                <button type="button" class="btn btn-disabled">Upload à brancher</button>
            </form>
        </div>
    </div>
@endsection
