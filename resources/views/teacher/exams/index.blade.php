@extends('layouts.app')

@section('title', 'Examens professeur')
@section('page_title', 'Gestion des examens')
@section('page_note', 'Liste des examens avec accès au détail, aux soumissions et aux rapports.')

@section('content')
    <div class="card">
        <div class="actions" style="justify-content: space-between; margin-bottom: 16px;">
            <div></div>
            <a class="btn btn-primary" href="{{ route('teacher.exams.create') }}">Créer un examen</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Statut</th>
                        <th>Soumissions</th>
                        <th>Rapports</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($exams as $exam)
                        <tr>
                            <td>{{ $exam->title }}</td>
                            <td><span class="status">{{ $exam->status }}</span></td>
                            <td>{{ $exam->submissions_count }}</td>
                            <td>{{ $exam->plagiarism_results_count }}</td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-secondary" href="{{ route('teacher.exams.show', $exam) }}">Détail</a>
                                    <a class="btn btn-secondary" href="{{ route('teacher.exams.submissions.index', $exam) }}">Soumissions</a>
                                    <a class="btn btn-secondary" href="{{ route('teacher.exams.reports.index', $exam) }}">Rapports</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"><div class="empty">Aucun examen disponible.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
