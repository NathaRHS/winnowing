@extends('layouts.app')

@section('title', 'Dashboard professeur')
@section('page_title', 'Tableau de bord professeur')
@section('page_note', 'Vue d’ensemble des examens, soumissions et rapports stockés.')

@section('content')
    <div class="grid cols-3">
        <div class="card">
            <div class="muted">Examens</div>
            <div class="stat-number">{{ $stats['exams'] }}</div>
        </div>
        <div class="card">
            <div class="muted">Soumissions</div>
            <div class="stat-number">{{ $stats['submissions'] }}</div>
        </div>
        <div class="card">
            <div class="muted">Rapports</div>
            <div class="stat-number">{{ $stats['reports'] }}</div>
        </div>
    </div>

    <div class="grid cols-2" style="margin-top: 18px;">
        <div class="card">
            <div class="actions" style="justify-content: space-between;">
                <h2>Examens récents</h2>
                <a class="btn btn-primary" href="{{ route('teacher.exams.create') }}">Créer un examen</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Professeur</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentExams as $exam)
                            <tr>
                                <td>{{ $exam->title }}</td>
                                <td>{{ $exam->teacher?->name ?? 'N/A' }}</td>
                                <td><a class="btn btn-secondary" href="{{ route('teacher.exams.show', $exam) }}">Voir</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3"><div class="empty">Aucun examen créé.</div></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <h2>Soumissions récentes</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Étudiant</th>
                            <th>Examen</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentSubmissions as $submission)
                            <tr>
                                <td>{{ $submission->student?->name ?? 'N/A' }}</td>
                                <td>{{ $submission->exam?->title ?? 'N/A' }}</td>
                                <td><a class="btn btn-secondary" href="{{ route('teacher.submissions.show', $submission) }}">Voir</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3"><div class="empty">Aucune soumission reçue.</div></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
