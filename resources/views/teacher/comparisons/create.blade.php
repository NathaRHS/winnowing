@extends('layouts.app')

@section('title', 'Comparer des soumissions')
@section('page_title', 'Comparer des soumissions')
@section('page_note', 'Selectionnez deux archives d un meme examen. Jaccard et Winnowing reutilisent le meme pipeline puis divergent sur leur calcul.')

@section('content')
    @if ($errors->any())
        <div class="card stack" style="margin-bottom: 18px; border-color: #f3c7c2;">
            <h2>Erreurs</h2>
            <ul class="list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid cols-2">
        <div class="card stack">
            <div class="actions" style="justify-content: space-between;">
                <h2 style="margin: 0;">Formulaire</h2>
                <a class="btn btn-secondary" href="{{ route('teacher.exams.show', $exam) }}">Retour a l examen</a>
            </div>
            <p class="muted">{{ $exam->title }}</p>

            @if ($submissions->count() < 2)
                <div class="empty">Il faut au moins deux soumissions pour lancer une comparaison.</div>
            @else
                <form class="stack" action="{{ route('teacher.exams.comparisons.store', $exam) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="submission_a_id">Soumission A</label>
                        <select id="submission_a_id" name="submission_a_id" required>
                            <option value="">Selectionner une soumission</option>
                            @foreach ($submissions as $submission)
                                <option value="{{ $submission->id }}" @selected(old('submission_a_id') == $submission->id)>
                                    {{ $submission->original_filename }} - {{ $submission->student?->name ?? 'N/A' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="submission_b_id">Soumission B</label>
                        <select id="submission_b_id" name="submission_b_id" required>
                            <option value="">Selectionner une soumission</option>
                            @foreach ($submissions as $submission)
                                <option value="{{ $submission->id }}" @selected(old('submission_b_id') == $submission->id)>
                                    {{ $submission->original_filename }} - {{ $submission->student?->name ?? 'N/A' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="method">Methode</label>
                        <select id="method" name="method" required>
                            <option value="jaccard" @selected(old('method', 'jaccard') === 'jaccard')>Jaccard</option>
                            <option value="winnowing" @selected(old('method') === 'winnowing')>Winnowing</option>
                        </select>
                    </div>

                    <div class="actions">
                        <button type="submit" class="btn btn-primary">Preparer la comparaison</button>
                    </div>
                </form>
            @endif
        </div>

        <div class="card stack">
            <h2>Resultat de comparaison</h2>
            @if (! $comparisonPreview)
                <div class="empty">Aucune comparaison preparee pour l instant.</div>
            @elseif ($comparisonPreview['method'] === 'winnowing')
                <div class="status success">{{ $comparisonPreview['message'] }}</div>
                <div class="grid cols-2">
                    <div class="card stack">
                        <h2>Score global</h2>
                        <div class="stat-number">{{ number_format($comparisonPreview['score'], 2) }}%</div>
                        <div class="meta">
                            <span>Niveau : {{ $comparisonPreview['niveau'] }}</span>
                            <span>Intersection : {{ $comparisonPreview['intersection_count'] }}</span>
                            <span>Union : {{ $comparisonPreview['union_count'] }}</span>
                        </div>
                    </div>

                    <div class="card stack">
                        <h2>Par langage</h2>
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Langage</th>
                                        <th>A</th>
                                        <th>B</th>
                                        <th>Intersection</th>
                                        <th>Union</th>
                                        <th>Score</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($comparisonPreview['details_langages'] as $language => $details)
                                        <tr>
                                            <td>{{ ucfirst($language) }}</td>
                                            <td>{{ $details['fingerprints_a'] }}</td>
                                            <td>{{ $details['fingerprints_b'] }}</td>
                                            <td>{{ $details['intersection_count'] }}</td>
                                            <td>{{ $details['union_count'] }}</td>
                                            <td>{{ number_format($details['score'], 2) }}%</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Champ</th>
                                <th>Soumission A</th>
                                <th>Soumission B</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Etudiant</td>
                                <td>{{ $comparisonPreview['submission_a']['student_name'] }}</td>
                                <td>{{ $comparisonPreview['submission_b']['student_name'] }}</td>
                            </tr>
                            <tr>
                                <td>Fichier</td>
                                <td>{{ $comparisonPreview['submission_a']['original_filename'] }}</td>
                                <td>{{ $comparisonPreview['submission_b']['original_filename'] }}</td>
                            </tr>
                            <tr>
                                <td>Fichiers de code retenus</td>
                                <td>{{ $comparisonPreview['submission_a']['total_code_files'] }}</td>
                                <td>{{ $comparisonPreview['submission_b']['total_code_files'] }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="grid cols-2">
                    <div class="card stack">
                        <h2>Soumission A</h2>
                        @foreach ($comparisonPreview['submission_a']['fingerprints_by_language'] as $language => $files)
                            <div>
                                <strong>{{ ucfirst($language) }}</strong>
                                <div class="muted">{{ count($files) }} fichier(s)</div>
                                @if (empty($files))
                                    <div class="empty" style="margin-top: 8px;">Aucun fichier retenu.</div>
                                @else
                                    @foreach ($files as $file)
                                        <div class="muted" style="margin-top: 8px;">{{ $file['path'] }}</div>
                                        <div class="muted">{{ $file['fingerprints_count'] }} empreinte(s)</div>
                                        <div class="code-box" style="min-height: 0;">{{ $file['fingerprints_preview'] }}</div>
                                        @if ($file['truncated'])
                                            <div class="muted">Apercu des empreintes tronque a 4000 caracteres.</div>
                                        @endif
                                    @endforeach
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <div class="card stack">
                        <h2>Soumission B</h2>
                        @foreach ($comparisonPreview['submission_b']['fingerprints_by_language'] as $language => $files)
                            <div>
                                <strong>{{ ucfirst($language) }}</strong>
                                <div class="muted">{{ count($files) }} fichier(s)</div>
                                @if (empty($files))
                                    <div class="empty" style="margin-top: 8px;">Aucun fichier retenu.</div>
                                @else
                                    @foreach ($files as $file)
                                        <div class="muted" style="margin-top: 8px;">{{ $file['path'] }}</div>
                                        <div class="muted">{{ $file['fingerprints_count'] }} empreinte(s)</div>
                                        <div class="code-box" style="min-height: 0;">{{ $file['fingerprints_preview'] }}</div>
                                        @if ($file['truncated'])
                                            <div class="muted">Apercu des empreintes tronque a 4000 caracteres.</div>
                                        @endif
                                    @endforeach
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="status success">Les deux archives ont ete trouvees, extraites, preparees et comparees.</div>
                <div class="grid cols-2">
                    <div class="card stack">
                        <h2>Score global</h2>
                        <div class="stat-number">{{ number_format($comparisonPreview['score'], 2) }}%</div>
                        <div class="meta">
                            <span>Niveau : {{ $comparisonPreview['niveau'] }}</span>
                            <span>Intersection : {{ $comparisonPreview['intersection_count'] }}</span>
                            <span>Union : {{ $comparisonPreview['union_count'] }}</span>
                        </div>
                    </div>

                    <div class="card stack">
                        <h2>Par langage</h2>
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Langage</th>
                                        <th>A</th>
                                        <th>B</th>
                                        <th>Intersection</th>
                                        <th>Union</th>
                                        <th>Score</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($comparisonPreview['details_langages'] as $language => $details)
                                        <tr>
                                            <td>{{ ucfirst($language) }}</td>
                                            <td>{{ $details['kgrams_a'] }}</td>
                                            <td>{{ $details['kgrams_b'] }}</td>
                                            <td>{{ $details['intersection_count'] }}</td>
                                            <td>{{ $details['union_count'] }}</td>
                                            <td>{{ number_format($details['score'], 2) }}%</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Champ</th>
                                <th>Soumission A</th>
                                <th>Soumission B</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Etudiant</td>
                                <td>{{ $comparisonPreview['submission_a']['student_name'] }}</td>
                                <td>{{ $comparisonPreview['submission_b']['student_name'] }}</td>
                            </tr>
                            <tr>
                                <td>Fichier</td>
                                <td>{{ $comparisonPreview['submission_a']['original_filename'] }}</td>
                                <td>{{ $comparisonPreview['submission_b']['original_filename'] }}</td>
                            </tr>
                            <tr>
                                <td>Chemin Storage</td>
                                <td>{{ $comparisonPreview['submission_a']['zip_path'] }}</td>
                                <td>{{ $comparisonPreview['submission_b']['zip_path'] }}</td>
                            </tr>
                            <tr>
                                <td>Taille</td>
                                <td>{{ number_format($comparisonPreview['submission_a']['size_bytes']) }} octets</td>
                                <td>{{ number_format($comparisonPreview['submission_b']['size_bytes']) }} octets</td>
                            </tr>
                            <tr>
                                <td>Statut</td>
                                <td>{{ $comparisonPreview['submission_a']['status'] }}</td>
                                <td>{{ $comparisonPreview['submission_b']['status'] }}</td>
                            </tr>
                            <tr>
                                <td>Dossier extrait</td>
                                <td>{{ $comparisonPreview['submission_a']['project_root'] }}</td>
                                <td>{{ $comparisonPreview['submission_b']['project_root'] }}</td>
                            </tr>
                            <tr>
                                <td>Fichiers de code retenus</td>
                                <td>{{ $comparisonPreview['submission_a']['total_code_files'] }}</td>
                                <td>{{ $comparisonPreview['submission_b']['total_code_files'] }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="grid cols-2">
                    <div class="card stack">
                        <h2>Soumission A</h2>
                        @foreach ($comparisonPreview['submission_a']['kgrams_by_language'] as $language => $files)
                            <div>
                                <strong>{{ ucfirst($language) }}</strong>
                                <div class="muted">{{ count($files) }} fichier(s)</div>
                                @if (empty($files))
                                    <div class="empty" style="margin-top: 8px;">Aucun fichier retenu.</div>
                                @else
                                    @foreach ($files as $file)
                                        <div class="muted" style="margin-top: 8px;">{{ $file['path'] }}</div>
                                        <div class="muted">{{ $file['kgrams_count'] }} k-gramme(s)</div>
                                        <div class="code-box" style="min-height: 0;">{{ $file['kgrams_preview'] }}</div>
                                        @if ($file['truncated'])
                                            <div class="muted">Apercu des k-grammes tronque a 4000 caracteres.</div>
                                        @endif
                                    @endforeach
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <div class="card stack">
                        <h2>Soumission B</h2>
                        @foreach ($comparisonPreview['submission_b']['kgrams_by_language'] as $language => $files)
                            <div>
                                <strong>{{ ucfirst($language) }}</strong>
                                <div class="muted">{{ count($files) }} fichier(s)</div>
                                @if (empty($files))
                                    <div class="empty" style="margin-top: 8px;">Aucun fichier retenu.</div>
                                @else
                                    @foreach ($files as $file)
                                        <div class="muted" style="margin-top: 8px;">{{ $file['path'] }}</div>
                                        <div class="muted">{{ $file['kgrams_count'] }} k-gramme(s)</div>
                                        <div class="code-box" style="min-height: 0;">{{ $file['kgrams_preview'] }}</div>
                                        @if ($file['truncated'])
                                            <div class="muted">Apercu des k-grammes tronque a 4000 caracteres.</div>
                                        @endif
                                    @endforeach
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
