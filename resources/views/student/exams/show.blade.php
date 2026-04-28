@extends('layouts.app')

@section('title', $exam->title)
@section('page_title', $exam->title)
@section('page_note', 'Detail de l examen cote etudiant avec depot ZIP.')

@section('content')
    @if ($errors->any())
        <div class="card stack" style="margin-bottom: 18px; border-color: #f3c7c2;">
            <h2>Erreurs de validation</h2>
            <ul class="list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="card" style="margin-bottom: 18px; border-color: #b7dfc8;">
            <span class="status success">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid cols-2">
        <div class="card stack">
            <div>
                <h2>Informations</h2>
                <p class="muted">{{ $exam->description ?: 'Aucune description fournie.' }}</p>
            </div>
            <div class="meta">
                <span>Professeur : {{ $exam->teacher?->name ?? 'N/A' }}</span>
                <span>Date limite : {{ optional($exam->deadline_at)->format('d/m/Y H:i') ?? 'Non definie' }}</span>
                <span>Statut : {{ $exam->status }}</span>
            </div>
            <div>
                <h3>Extensions autorisees</h3>
                <p>{{ $exam->allowedExtensions->pluck('extension')->join(', ') ?: 'Aucune extension definie' }}</p>
            </div>
            <div>
                <h3>Fichiers exclus</h3>
                <p>{{ $exam->excludedFiles->pluck('filename')->join(', ') ?: 'Aucun fichier exclu' }}</p>
            </div>
        </div>
        <div class="card stack">
            <div>
                <h2>Deposer un projet ZIP</h2>
                <p class="muted">Choisissez l etudiant concerne puis deposez une archive ZIP pour cette soumission.</p>
            </div>
            <form class="stack" action="{{ route('student.exams.upload', $exam) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="student_id">Etudiant</label>
                    <select id="student_id" name="student_id" required>
                        <option value="">Selectionner un etudiant</option>
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}" @selected(old('student_id') == $student->id)>
                                {{ $student->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="fichier">Archive ZIP</label>
                    <input id="fichier" type="file" name="fichier" accept=".zip" required>
                </div>
                <button type="submit" class="btn">Deposer</button>
            </form>
        </div>
    </div>
@endsection
