@extends('layouts.app')

@section('title', 'Rapports')
@section('page_title', 'Rapports de similitude')
@section('page_note', 'Classement des paires de soumissions par score décroissant.')

@section('content')
    <div class="card">
        <div class="actions" style="justify-content: space-between; margin-bottom: 16px;">
            <a class="btn btn-secondary" href="{{ route('teacher.exams.show', $exam) }}">Retour à l’examen</a>
            <span class="badge">{{ $results->count() }} paires</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Étudiant A</th>
                        <th>Étudiant B</th>
                        <th>Score</th>
                        <th>Empreintes communes</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($results as $result)
                        <tr>
                            <td>{{ $result->submissionA?->student?->name ?? 'N/A' }}</td>
                            <td>{{ $result->submissionB?->student?->name ?? 'N/A' }}</td>
                            <td>{{ number_format((float) $result->similarity_score, 2) }}%</td>
                            <td>{{ $result->matching_fingerprint_count ?? '-' }}</td>
                            <td><a class="btn btn-primary" href="{{ route('teacher.reports.show', $result) }}">Comparer</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"><div class="empty">Aucun résultat stocké pour cet examen.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
