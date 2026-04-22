@extends('layouts.app')

@section('title', 'Accueil')
@section('page_title', 'Accueil du projet')
@section('page_note', 'Point d’entrée pour parcourir les espaces étudiant et professeur.')

@section('content')
    <div class="grid cols-3">
        <div class="card">
            <div class="muted">Professeurs</div>
            <div class="stat-number">{{ $stats['teachers'] }}</div>
        </div>
        <div class="card">
            <div class="muted">Étudiants</div>
            <div class="stat-number">{{ $stats['students'] }}</div>
        </div>
        <div class="card">
            <div class="muted">Examens</div>
            <div class="stat-number">{{ $stats['exams'] }}</div>
        </div>
        <div class="card">
            <div class="muted">Soumissions</div>
            <div class="stat-number">{{ $stats['submissions'] }}</div>
        </div>
        <div class="card">
            <div class="muted">Rapports stockés</div>
            <div class="stat-number">{{ $stats['results'] }}</div>
        </div>
        <div class="card">
            <div class="muted">Navigation</div>
            <div class="actions" style="margin-top: 12px;">
                <a class="btn btn-primary" href="{{ route('student.dashboard') }}">Espace étudiant</a>
                <a class="btn btn-secondary" href="{{ route('teacher.dashboard') }}">Espace professeur</a>
            </div>
        </div>
    </div>
@endsection
