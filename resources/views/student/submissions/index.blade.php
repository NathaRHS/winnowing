@extends('layouts.app')

@section('title', 'Mes soumissions')
@section('page_title', 'Historique des soumissions')
@section('page_note', 'Vue etudiante avec suppression de soumissions de test.')

@section('content')
    @if (session('success'))
        <div class="card" style="margin-bottom: 18px; border-color: #b7dfc8;">
            <span class="status success">{{ session('success') }}</span>
        </div>
    @endif

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Examen</th>
                        <th>Etudiant</th>
                        <th>Fichier</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($submissions as $submission)
                        <tr>
                            <td>{{ $submission->exam?->title ?? 'N/A' }}</td>
                            <td>{{ $submission->student?->name ?? 'N/A' }}</td>
                            <td>{{ $submission->original_filename }}</td>
                            <td><span class="status">{{ $submission->status }}</span></td>
                            <td>{{ optional($submission->submitted_at)->format('d/m/Y H:i') ?? '-' }}</td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-secondary" href="{{ route('student.submissions.show', $submission) }}">Voir</a>
                                    <form action="{{ route('student.submissions.destroy', $submission) }}" method="POST" onsubmit="return confirm('Supprimer cette soumission ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-secondary">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty">Aucune soumission disponible.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">
            {{ $submissions->links() }}
        </div>
    </div>
@endsection
