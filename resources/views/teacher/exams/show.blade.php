@extends('layouts.app')

@section('title', $exam->title)
@section('page_title', $exam->title)
@section('page_note', 'Vue professeur détaillant les règles, les soumissions et les accès rapides.')

@section('content')
    <div class="grid cols-2">
        <div class="card stack">
            <h2>Résumé</h2>
            <p class="muted">{{ $exam->description ?: 'Aucune description fournie.' }}</p>
            <div class="meta">
                <span>Créé par : {{ $exam->teacher?->name ?? 'N/A' }}</span>
                <span>Statut : {{ $exam->status }}</span>
                <span>Analyse : {{ $exam->analysis_status }}</span>
                <span>Date limite : {{ optional($exam->deadline_at)->format('d/m/Y H:i') ?? 'Non définie' }}</span>
            </div>
            <div class="actions">
                <a class="btn btn-primary" href="{{ route('teacher.exams.edit', $exam) }}">Modifier</a>
                <a class="btn btn-secondary" href="{{ route('teacher.exams.submissions.index', $exam) }}">Voir les soumissions</a>
                <a class="btn btn-secondary" href="{{ route('teacher.exams.comparisons.create', $exam) }}">Comparer des soumissions</a>
                <a class="btn btn-secondary" href="{{ route('teacher.exams.reports.index', $exam) }}">Voir les rapports</a>
            </div>
        </div>

        <div class="card stack">
            <h2>Règles</h2>
            <p><strong>k-gram :</strong> {{ $exam->k_gram_length }}</p>
            <p><strong>Fenêtre :</strong> {{ $exam->window_size }}</p>
            <p><strong>Soumissions :</strong> {{ $exam->submissions_count }}</p>
            <p><strong>Rapports :</strong> {{ $exam->plagiarism_results_count }}</p>
            <p><strong>Extensions :</strong> {{ $exam->allowedExtensions->pluck('extension')->join(', ') ?: 'Aucune' }}</p>
            <p><strong>Exclusions :</strong> {{ $exam->excludedFiles->pluck('filename')->join(', ') ?: 'Aucune' }}</p>
        </div>
    </div>
@endsection
