@extends('layouts.app')

@section('title', 'Créer un examen')
@section('page_title', 'Créer un examen')
@section('page_note', 'Le formulaire Blade est prêt. La persistance POST sera branchée ensuite.')

@section('content')
    <div class="card stack">
        <form class="stack">
            <div class="form-grid">
                <div class="form-group">
                    <label>Titre</label>
                    <input type="text" placeholder="Examen Laravel - TP 1">
                </div>
                <div class="form-group">
                    <label>Date limite</label>
                    <input type="datetime-local">
                </div>
                <div class="form-group">
                    <label>k-gram</label>
                    <input type="number" value="25">
                </div>
                <div class="form-group">
                    <label>Taille de fenêtre</label>
                    <input type="number" value="4">
                </div>
                <div class="form-group full">
                    <label>Description</label>
                    <textarea placeholder="Décrivez les consignes de l'examen."></textarea>
                </div>
                <div class="form-group full">
                    <label>Extensions autorisées</label>
                    <input type="text" placeholder=".php, .html, .css, .js">
                </div>
                <div class="form-group full">
                    <label>Fichiers à exclure</label>
                    <input type="text" placeholder="vendor, package-lock.json, composer.lock">
                </div>
            </div>
            <div class="actions">
                <button type="button" class="btn btn-disabled">Enregistrement à brancher</button>
                <a class="btn btn-secondary" href="{{ route('teacher.exams.index') }}">Retour</a>
            </div>
        </form>
    </div>
@endsection
