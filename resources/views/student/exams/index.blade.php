@extends('layouts.app')

@section('title', 'Examens étudiants')
@section('page_title', 'Examens disponibles')
@section('page_note', 'Vue étudiante des examens avec règles de dépôt visibles.')

@section('content')
    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Professeur</th>
                        <th>Date limite</th>
                        <th>Extensions</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($exams as $exam)
                        <tr>
                            <td>{{ $exam->title }}</td>
                            <td>{{ $exam->teacher?->name ?? 'N/A' }}</td>
                            <td>{{ optional($exam->deadline_at)->format('d/m/Y H:i') ?? 'Non définie' }}</td>
                            <td>{{ $exam->allowedExtensions->pluck('extension')->join(', ') ?: 'Aucune' }}</td>
                            <td><a class="btn btn-primary" href="{{ route('student.exams.show', $exam) }}">Ouvrir</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty">Aucun examen configuré.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
