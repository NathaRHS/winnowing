@extends('layouts.app')

@section('title', 'Dashboard étudiant')
@section('page_title', 'Tableau de bord étudiant')
@section('page_note', 'Liste des examens ouverts et aperçu des soumissions récentes.')

@section('content')
    <div class="grid cols-2">
        <div class="card">
            <h2>Examens ouverts</h2>
            @if($openExams->isEmpty())
                <div class="empty">Aucun examen n’est disponible pour le moment.</div>
            @else
                <div class="stack">
                    @foreach($openExams as $exam)
                        <div class="card" style="padding: 16px;">
                            <div class="actions" style="justify-content: space-between;">
                                <strong>{{ $exam->title }}</strong>
                                <span class="status">{{ $exam->status }}</span>
                            </div>
                            <div class="meta" style="margin-top: 8px;">
                                <span>Date limite : {{ optional($exam->deadline_at)->format('d/m/Y H:i') ?? 'Non définie' }}</span>
                                <span>Extensions : {{ $exam->allowedExtensions->pluck('extension')->join(', ') ?: 'Aucune' }}</span>
                            </div>
                            <div class="actions" style="margin-top: 12px;">
                                <a class="btn btn-primary" href="{{ route('student.exams.show', $exam) }}">Voir l’examen</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="card">
            <h2>Soumissions récentes</h2>
            @if($recentSubmissions->isEmpty())
                <div class="empty">Aucune soumission enregistrée pour l’instant.</div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Étudiant</th>
                                <th>Examen</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentSubmissions as $submission)
                                <tr>
                                    <td>{{ $submission->student?->name ?? 'N/A' }}</td>
                                    <td>{{ $submission->exam?->title ?? 'N/A' }}</td>
                                    <td><span class="status">{{ $submission->status }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
