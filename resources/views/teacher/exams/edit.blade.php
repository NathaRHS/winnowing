@extends('layouts.app')

@section('title', 'Modifier examen')
@section('page_title', 'Modifier ' . $exam->title)
@section('page_note', 'Le formulaire est pré-rempli sur la base du modèle existant.')

@section('content')
    <div class="card stack">
        <form class="stack">
            <div class="form-grid">
                <div class="form-group">
                    <label>Titre</label>
                    <input type="text" value="{{ $exam->title }}">
                </div>
                <div class="form-group">
                    <label>Date limite</label>
                    <input type="text" value="{{ optional($exam->deadline_at)->format('Y-m-d H:i') }}">
                </div>
                <div class="form-group">
                    <label>Statut</label>
                    <input type="text" value="{{ $exam->status }}">
                </div>
                <div class="form-group">
                    <label>Analyse</label>
                    <input type="text" value="{{ $exam->analysis_status }}">
                </div>
                <div class="form-group">
                    <label>k-gram</label>
                    <input type="number" value="{{ $exam->k_gram_length }}">
                </div>
                <div class="form-group">
                    <label>Fenêtre</label>
                    <input type="number" value="{{ $exam->window_size }}">
                </div>
                <div class="form-group full">
                    <label>Description</label>
                    <textarea>{{ $exam->description }}</textarea>
                </div>
                <div class="form-group full">
                    <label>Extensions autorisées</label>
                    <input type="text" value="{{ $exam->allowedExtensions->pluck('extension')->join(', ') }}">
                </div>
                <div class="form-group full">
                    <label>Fichiers exclus</label>
                    <input type="text" value="{{ $exam->excludedFiles->pluck('filename')->join(', ') }}">
                </div>
            </div>
            <div class="actions">
                <button type="button" class="btn btn-disabled">Mise à jour à brancher</button>
                <a class="btn btn-secondary" href="{{ route('teacher.exams.show', $exam) }}">Annuler</a>
            </div>
        </form>
    </div>
@endsection
