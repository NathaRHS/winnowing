@extends('layouts.app')

@section('title', 'Comparaison détaillée')
@section('page_title', 'Comparaison détaillée')
@section('page_note', 'Vue côte à côte prête pour le futur surlignage des zones similaires.')

@section('content')
    <div class="card stack">
        <div class="meta">
            <span>Examen : {{ $result->exam?->title ?? 'N/A' }}</span>
            <span>Score : {{ number_format((float) $result->similarity_score, 2) }}%</span>
            <span>Statut : {{ $result->status }}</span>
        </div>
        <div class="grid cols-2">
            <div class="card stack">
                <h2>{{ $result->submissionA?->student?->name ?? 'Étudiant A' }}</h2>
                <p class="muted">{{ $result->submissionA?->original_filename ?? 'Aucune archive' }}</p>
                <div class="code-box">Prévisualisation du code source A à brancher après l’étape d’extraction et de normalisation.</div>
            </div>
            <div class="card stack">
                <h2>{{ $result->submissionB?->student?->name ?? 'Étudiant B' }}</h2>
                <p class="muted">{{ $result->submissionB?->original_filename ?? 'Aucune archive' }}</p>
                <div class="code-box">Prévisualisation du code source B à brancher après l’étape d’extraction et de normalisation.</div>
            </div>
        </div>
    </div>
@endsection
