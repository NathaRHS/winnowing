@extends('layouts.app')

@section('title', 'Soumissions examen')
@section('page_title', 'Soumissions de ' . $exam->title)
@section('page_note', 'Vue professeur par examen avec suppression de soumissions.')

@section('content')
    @if (session('success'))
        <div class="card" style="margin-bottom: 18px; border-color: #b7dfc8;">
            <span class="status success">{{ session('success') }}</span>
        </div>
    @endif

    <div class="card">
        <div class="actions" style="justify-content: space-between; margin-bottom: 16px;">
            <a class="btn btn-secondary" href="{{ route('teacher.exams.show', $exam) }}">Retour a l examen</a>
            <button type="button" class="btn btn-disabled">Lancer l analyse a brancher</button>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Etudiant</th>
                        <th>Archive</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($submissions as $submission)
                        <tr>
                            <td>{{ $submission->student?->name ?? 'N/A' }}</td>
                            <td>{{ $submission->original_filename }}</td>
                            <td><span class="status">{{ $submission->status }}</span></td>
                            <td>{{ optional($submission->submitted_at)->format('d/m/Y H:i') ?? '-' }}</td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-secondary" href="{{ route('teacher.submissions.show', $submission) }}">Voir</a>
                                    <form action="{{ route('teacher.submissions.destroy', $submission) }}" method="POST" onsubmit="return confirm('Supprimer cette soumission ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-secondary">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"><div class="empty">Aucune soumission pour cet examen.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
