<?php

namespace App\Services;

use App\Models\Submission;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use ZipArchive;

class PlagiarismChecker
{
    private const DOSSIERS_IGNORES = [
        'node_modules',
        'vendor',
        '.git',
        'storage',
        'build',
        'dist',
    ];

    private const EXTENSIONS_LANGAGES = [
        'php' => ['php'],
        'javascript' => ['js'],
        'python' => ['py'],
        'java' => ['java'],
    ];

    private const MOTS_CLES_LANGAGES = [
        'php' => ['function', 'return', 'if', 'else', 'foreach', 'for', 'while', 'class'],
        'javascript' => ['function', 'return', 'if', 'else', 'for', 'while', 'const', 'let', 'var', 'class'],
        'python' => ['def', 'return', 'if', 'else', 'elif', 'for', 'while', 'class'],
        'java' => ['class', 'public', 'private', 'protected', 'static', 'void', 'return', 'if', 'else', 'for', 'while'],
    ];

    public function faireJaccard(Submission $soumissionA, Submission $soumissionB): array
    {
        $donneesBrutesSoumissionA = $this->preparerSoumissionJusquAuxKgrammes($soumissionA, 'project_a');
        $donneesBrutesSoumissionB = $this->preparerSoumissionJusquAuxKgrammes($soumissionB, 'project_b');

        $apercuSoumissionA = $this->preparerDonneesJaccard($donneesBrutesSoumissionA);
        $apercuSoumissionB = $this->preparerDonneesJaccard($donneesBrutesSoumissionB);
        $resultatJaccard = $this->calculerResultatJaccard(
            $apercuSoumissionA['kgrams_by_language'],
            $apercuSoumissionB['kgrams_by_language']
        );

        return [
            'method' => 'jaccard',
            'submission_a' => $apercuSoumissionA,
            'submission_b' => $apercuSoumissionB,
            'score' => $resultatJaccard['score'],
            'niveau' => $resultatJaccard['niveau'],
            'intersection_count' => $resultatJaccard['intersection_count'],
            'union_count' => $resultatJaccard['union_count'],
            'details_langages' => $resultatJaccard['details_langages'],
        ];
    }

    public function faireWinnowing(Submission $soumissionA, Submission $soumissionB): array
    {
        $donneesBrutesSoumissionA = $this->preparerSoumissionJusquAuxKgrammes($soumissionA, 'project_a');
        $donneesBrutesSoumissionB = $this->preparerSoumissionJusquAuxKgrammes($soumissionB, 'project_b');

        $apercuSoumissionA = $this->preparerDonneesWinnowing($donneesBrutesSoumissionA);
        $apercuSoumissionB = $this->preparerDonneesWinnowing($donneesBrutesSoumissionB);
        $resultatWinnowing = $this->calculerResultatWinnowing(
            $apercuSoumissionA['fingerprints_by_language'],
            $apercuSoumissionB['fingerprints_by_language']
        );

        return [
            'method' => 'winnowing',
            'submission_a' => $apercuSoumissionA,
            'submission_b' => $apercuSoumissionB,
            'message' => 'Winnowing termine : les k-grammes ont ete haches, groupes en fenetres, reduits en empreintes puis compares.',
            'score' => $resultatWinnowing['score'],
            'niveau' => $resultatWinnowing['niveau'],
            'intersection_count' => $resultatWinnowing['intersection_count'],
            'union_count' => $resultatWinnowing['union_count'],
            'details_langages' => $resultatWinnowing['details_langages'],
        ];
    }

    private function preparerSoumissionJusquAuxKgrammes(Submission $soumission, string $dossierTemporaire): array
    {
        $cheminZip = $this->recupererCheminZip($soumission);
        $racineProjet = $this->extraireArchive($soumission, $dossierTemporaire);
        $fichiersParLangage = $this->scannerFichiersProjet($racineProjet);
        $contenusParLangage = $this->lireFichiersProjet($racineProjet, $fichiersParLangage);
        $contenusNettoyesParLangage = $this->nettoyerFichiersProjet($contenusParLangage);
        $tokensParLangage = $this->tokeniserFichiersProjet($contenusNettoyesParLangage);
        $kgrammesParLangage = $this->genererKgrammesFichiersProjet($tokensParLangage);
        $tousLesFichiers = [];

        foreach ($fichiersParLangage as $langage => $fichiers) {
            foreach ($fichiers as $fichier) {
                $tousLesFichiers[] = [
                    'language' => $langage,
                    'path' => $fichier,
                ];
            }
        }

        return [
            'submission_id' => $soumission->id,
            'student_name' => $soumission->student?->name ?? 'N/A',
            'original_filename' => $soumission->original_filename,
            'zip_path' => $soumission->zip_path,
            'absolute_path' => $cheminZip,
            'size_bytes' => Storage::size($soumission->zip_path),
            'status' => $soumission->status,
            'project_root' => $racineProjet,
            'total_code_files' => count($tousLesFichiers),
            'files_by_language' => $fichiersParLangage,
            'file_contents_by_language' => $contenusParLangage,
            'cleaned_file_contents_by_language' => $contenusNettoyesParLangage,
            'tokens_by_language' => $tokensParLangage,
            'kgrams_by_language' => $kgrammesParLangage,
            'all_files' => $tousLesFichiers,
        ];
    }

    private function preparerDonneesJaccard(array $donneesSoumission): array
    {
        return $donneesSoumission;
    }

    private function preparerDonneesWinnowing(array $donneesSoumission): array
    {
        $hachagesParLangage = $this->hacherKgrammesFichiersProjet($donneesSoumission['kgrams_by_language']);
        $fenetresParLangage = $this->construireFenetresFichiersProjet($hachagesParLangage);
        $empreintesParLangage = $this->selectionnerEmpreintesFichiersProjet($fenetresParLangage);

        return array_merge($donneesSoumission, [
            'hashes_by_language' => $hachagesParLangage,
            'windows_by_language' => $fenetresParLangage,
            'fingerprints_by_language' => $empreintesParLangage,
        ]);
    }

    private function calculerResultatJaccard(array $kgrammesSoumissionA, array $kgrammesSoumissionB): array
    {
        $detailsLangages = [];
        $intersectionTotale = 0;
        $unionTotale = 0;

        foreach ($this->recupererLangagesSupportes() as $langage) {
            $ensembleA = $this->construireEnsembleKgrammes($kgrammesSoumissionA[$langage] ?? []);
            $ensembleB = $this->construireEnsembleKgrammes($kgrammesSoumissionB[$langage] ?? []);
            $intersection = $this->calculerIntersection($ensembleA, $ensembleB);
            $union = $this->calculerUnion($ensembleA, $ensembleB);
            $scoreLangage = $this->calculerSimilariteJaccard($ensembleA, $ensembleB);

            $detailsLangages[$langage] = [
                'kgrams_a' => count($ensembleA),
                'kgrams_b' => count($ensembleB),
                'intersection_count' => count($intersection),
                'union_count' => count($union),
                'score' => $scoreLangage,
            ];

            $intersectionTotale += count($intersection);
            $unionTotale += count($union);
        }

        $scoreGlobal = $unionTotale === 0
            ? 0.0
            : round(($intersectionTotale / $unionTotale) * 100, 2);

        return [
            'score' => $scoreGlobal,
            'niveau' => $this->determinerNiveauSimilarite($scoreGlobal),
            'intersection_count' => $intersectionTotale,
            'union_count' => $unionTotale,
            'details_langages' => $detailsLangages,
        ];
    }

    private function calculerResultatWinnowing(array $empreintesSoumissionA, array $empreintesSoumissionB): array
    {
        $detailsLangages = [];
        $intersectionTotale = 0;
        $unionTotale = 0;

        foreach ($this->recupererLangagesSupportes() as $langage) {
            $ensembleA = $this->construireEnsembleEmpreintes($empreintesSoumissionA[$langage] ?? []);
            $ensembleB = $this->construireEnsembleEmpreintes($empreintesSoumissionB[$langage] ?? []);
            $intersection = $this->calculerIntersection($ensembleA, $ensembleB);
            $union = $this->calculerUnion($ensembleA, $ensembleB);
            $scoreLangage = $this->calculerSimilariteEmpreintes($ensembleA, $ensembleB);

            $detailsLangages[$langage] = [
                'fingerprints_a' => count($ensembleA),
                'fingerprints_b' => count($ensembleB),
                'intersection_count' => count($intersection),
                'union_count' => count($union),
                'score' => $scoreLangage,
            ];

            $intersectionTotale += count($intersection);
            $unionTotale += count($union);
        }

        $scoreGlobal = $unionTotale === 0
            ? 0.0
            : round(($intersectionTotale / $unionTotale) * 100, 2);

        return [
            'score' => $scoreGlobal,
            'niveau' => $this->determinerNiveauSimilarite($scoreGlobal),
            'intersection_count' => $intersectionTotale,
            'union_count' => $unionTotale,
            'details_langages' => $detailsLangages,
        ];
    }

    private function construireEnsembleKgrammes(array $kgrammesParFichier): array
    {
        $ensemble = [];

        foreach ($kgrammesParFichier as $fichier) {
            foreach ($fichier['kgrams'] as $kgramme) {
                $kgrammeTexte = $this->convertirKgrammeEnTexte($kgramme);
                $ensemble[$kgrammeTexte] = $kgrammeTexte;
            }
        }

        ksort($ensemble);

        return array_values($ensemble);
    }

    private function construireEnsembleEmpreintes(array $empreintesParFichier): array
    {
        $ensemble = [];

        foreach ($empreintesParFichier as $fichier) {
            foreach ($fichier['fingerprints'] as $empreinte) {
                $empreinteTexte = (string) $empreinte;
                $ensemble[$empreinteTexte] = $empreinteTexte;
            }
        }

        ksort($ensemble);

        return array_values($ensemble);
    }

    private function calculerIntersection(array $ensembleA, array $ensembleB): array
    {
        return array_values(array_intersect($ensembleA, $ensembleB));
    }

    private function calculerUnion(array $ensembleA, array $ensembleB): array
    {
        $union = array_merge($ensembleA, $ensembleB);
        $unionUnique = [];

        foreach ($union as $element) {
            $unionUnique[$element] = $element;
        }

        ksort($unionUnique);

        return array_values($unionUnique);
    }

    private function calculerSimilariteJaccard(array $ensembleA, array $ensembleB): float
    {
        $intersection = $this->calculerIntersection($ensembleA, $ensembleB);
        $union = $this->calculerUnion($ensembleA, $ensembleB);

        if (count($union) === 0) {
            return 0.0;
        }

        return round((count($intersection) / count($union)) * 100, 2);
    }

    private function calculerSimilariteEmpreintes(array $ensembleA, array $ensembleB): float
    {
        $intersection = $this->calculerIntersection($ensembleA, $ensembleB);
        $union = $this->calculerUnion($ensembleA, $ensembleB);

        if (count($union) === 0) {
            return 0.0;
        }

        return round((count($intersection) / count($union)) * 100, 2);
    }

    private function determinerNiveauSimilarite(float $score): string
    {
        if ($score <= 30) {
            return 'faible';
        }

        if ($score <= 60) {
            return 'moyen';
        }

        if ($score <= 80) {
            return 'eleve';
        }

        return 'tres suspect';
    }

    private function recupererCheminZip(Submission $soumission): string
    {
        if (! $soumission->zip_path) {
            throw new RuntimeException('Une soumission ne contient aucun chemin d archive.');
        }

        if (! Storage::exists($soumission->zip_path)) {
            throw new RuntimeException('Archive introuvable pour ' . $soumission->original_filename . '.');
        }

        $flux = Storage::readStream($soumission->zip_path);

        if (! is_resource($flux)) {
            throw new RuntimeException('Impossible de lire l archive ' . $soumission->original_filename . '.');
        }

        fclose($flux);

        return Storage::path($soumission->zip_path);
    }

    private function extraireArchive(Submission $soumission, string $dossierTemporaire): string
    {
        $cheminZip = $this->recupererCheminZip($soumission);
        $racineExtraction = Storage::path('plagiarism/' . $dossierTemporaire . '/submission-' . $soumission->id);

        if (File::exists($racineExtraction)) {
            File::deleteDirectory($racineExtraction);
        }

        File::ensureDirectoryExists($racineExtraction);

        $archive = new ZipArchive();
        $resultatOuverture = $archive->open($cheminZip);

        if ($resultatOuverture !== true) {
            throw new RuntimeException('Impossible d ouvrir l archive ' . $soumission->original_filename . '.');
        }

        if (! $archive->extractTo($racineExtraction)) {
            $archive->close();
            throw new RuntimeException('Impossible d extraire l archive ' . $soumission->original_filename . '.');
        }

        $archive->close();

        return $racineExtraction;
    }

    private function scannerFichiersProjet(string $racineProjet): array
    {
        $fichiersParLangage = [
            'php' => [],
            'javascript' => [],
            'python' => [],
            'java' => [],
        ];

        if (! File::isDirectory($racineProjet)) {
            return $fichiersParLangage;
        }

        $iterateur = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($racineProjet, RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($iterateur as $informationFichier) {
            if (! $informationFichier->isFile()) {
                continue;
            }

            $cheminAbsolu = $informationFichier->getPathname();
            $cheminRelatif = str_replace('\\', '/', substr($cheminAbsolu, strlen($racineProjet) + 1));

            if ($this->doitIgnorerChemin($cheminRelatif)) {
                continue;
            }

            $langage = $this->detecterLangageDepuisChemin($cheminRelatif);

            if (! $langage) {
                continue;
            }

            $fichiersParLangage[$langage][] = $cheminRelatif;
        }

        foreach ($fichiersParLangage as $langage => $fichiers) {
            sort($fichiers);
            $fichiersParLangage[$langage] = $fichiers;
        }

        return $fichiersParLangage;
    }

    private function doitIgnorerChemin(string $cheminRelatif): bool
    {
        $segments = explode('/', $cheminRelatif);

        foreach ($segments as $segment) {
            if (in_array($segment, self::DOSSIERS_IGNORES, true)) {
                return true;
            }
        }

        return false;
    }

    private function detecterLangageDepuisChemin(string $cheminRelatif): ?string
    {
        $extension = strtolower(pathinfo($cheminRelatif, PATHINFO_EXTENSION));

        foreach (self::EXTENSIONS_LANGAGES as $langage => $extensions) {
            if (in_array($extension, $extensions, true)) {
                return $langage;
            }
        }

        return null;
    }

    private function recupererLangagesSupportes(): array
    {
        return array_keys(self::EXTENSIONS_LANGAGES);
    }

    private function lireFichiersProjet(string $racineProjet, array $fichiersParLangage): array
    {
        $contenusParLangage = [];

        foreach ($fichiersParLangage as $langage => $fichiers) {
            $contenusParLangage[$langage] = [];

            foreach ($fichiers as $cheminRelatif) {
                $cheminAbsolu = $racineProjet . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cheminRelatif);

                if (! File::exists($cheminAbsolu) || ! File::isFile($cheminAbsolu)) {
                    continue;
                }

                $contenu = File::get($cheminAbsolu);
                $contenuNormalise = str_replace("\r\n", "\n", $contenu);

                $contenusParLangage[$langage][] = [
                    'path' => $cheminRelatif,
                    'content' => $this->limiterApercu($contenuNormalise),
                    'truncated' => strlen($contenuNormalise) > 4000,
                ];
            }
        }

        return $contenusParLangage;
    }

    private function nettoyerFichiersProjet(array $contenusParLangage): array
    {
        $contenusNettoyesParLangage = [];

        foreach ($contenusParLangage as $langage => $fichiers) {
            $contenusNettoyesParLangage[$langage] = [];

            foreach ($fichiers as $fichier) {
                $codeNettoye = $this->nettoyerCode($fichier['content'], $langage);

                $contenusNettoyesParLangage[$langage][] = [
                    'path' => $fichier['path'],
                    'content' => $this->limiterApercu($codeNettoye),
                    'truncated' => strlen($codeNettoye) > 4000,
                ];
            }
        }

        return $contenusNettoyesParLangage;
    }

    private function tokeniserFichiersProjet(array $contenusNettoyesParLangage): array
    {
        $tokensParLangage = [];

        foreach ($contenusNettoyesParLangage as $langage => $fichiers) {
            $tokensParLangage[$langage] = [];

            foreach ($fichiers as $fichier) {
                $tokens = $this->tokeniserCode($fichier['content'], $langage);

                $tokensParLangage[$langage][] = [
                    'path' => $fichier['path'],
                    'tokens' => $tokens,
                    'tokens_count' => count($tokens),
                    'tokens_preview' => $this->limiterApercu(implode(' ', $tokens)),
                    'truncated' => strlen(implode(' ', $tokens)) > 4000,
                ];
            }
        }

        return $tokensParLangage;
    }

    private function genererKgrammesFichiersProjet(array $tokensParLangage, int $taille = 5): array
    {
        $kgrammesParLangage = [];

        foreach ($tokensParLangage as $langage => $fichiers) {
            $kgrammesParLangage[$langage] = [];

            foreach ($fichiers as $fichier) {
                $kgrammes = $this->genererKgrammes($fichier['tokens'], $taille);
                $apercuKgrammes = $this->convertirKgrammesEnTexte($kgrammes);

                $kgrammesParLangage[$langage][] = [
                    'path' => $fichier['path'],
                    'kgrams' => $kgrammes,
                    'kgrams_count' => count($kgrammes),
                    'kgrams_preview' => $this->limiterApercu($apercuKgrammes),
                    'truncated' => strlen($apercuKgrammes) > 4000,
                ];
            }
        }

        return $kgrammesParLangage;
    }

    private function hacherKgrammesFichiersProjet(array $kgrammesParLangage): array
    {
        $hachagesParLangage = [];

        foreach ($kgrammesParLangage as $langage => $fichiers) {
            $hachagesParLangage[$langage] = [];

            foreach ($fichiers as $fichier) {
                $hachages = $this->hacherKgrammes($fichier['kgrams']);
                $apercuHachages = $this->convertirHachagesEnTexte($hachages);

                $hachagesParLangage[$langage][] = [
                    'path' => $fichier['path'],
                    'hashes' => $hachages,
                    'hashes_count' => count($hachages),
                    'hashes_preview' => $this->limiterApercu($apercuHachages),
                    'truncated' => strlen($apercuHachages) > 4000,
                ];
            }
        }

        return $hachagesParLangage;
    }

    private function construireFenetresFichiersProjet(array $hachagesParLangage, int $tailleFenetre = 4): array
    {
        $fenetresParLangage = [];

        foreach ($hachagesParLangage as $langage => $fichiers) {
            $fenetresParLangage[$langage] = [];

            foreach ($fichiers as $fichier) {
                $fenetres = $this->construireFenetres($fichier['hashes'], $tailleFenetre);
                $apercuFenetres = $this->convertirFenetresEnTexte($fenetres);

                $fenetresParLangage[$langage][] = [
                    'path' => $fichier['path'],
                    'windows' => $fenetres,
                    'windows_count' => count($fenetres),
                    'windows_preview' => $this->limiterApercu($apercuFenetres),
                    'truncated' => strlen($apercuFenetres) > 4000,
                ];
            }
        }

        return $fenetresParLangage;
    }

    private function selectionnerEmpreintesFichiersProjet(array $fenetresParLangage): array
    {
        $empreintesParLangage = [];

        foreach ($fenetresParLangage as $langage => $fichiers) {
            $empreintesParLangage[$langage] = [];

            foreach ($fichiers as $fichier) {
                $empreintes = $this->selectionnerEmpreintes($fichier['windows']);
                $apercuEmpreintes = $this->convertirEmpreintesEnTexte($empreintes);

                $empreintesParLangage[$langage][] = [
                    'path' => $fichier['path'],
                    'fingerprints' => $empreintes,
                    'fingerprints_count' => count($empreintes),
                    'fingerprints_preview' => $this->limiterApercu($apercuEmpreintes),
                    'truncated' => strlen($apercuEmpreintes) > 4000,
                ];
            }
        }

        return $empreintesParLangage;
    }

    private function nettoyerCode(string $code, string $langage): string
    {
        $codeNormalise = $this->normaliserSautsDeLigne($code);
        $codeSansCommentaires = $this->supprimerCommentairesSelonLangage($codeNormalise, $langage);

        return $this->reduireEspacesInutiles($codeSansCommentaires);
    }

    private function normaliserSautsDeLigne(string $code): string
    {
        return str_replace("\r\n", "\n", $code);
    }

    private function supprimerCommentairesSelonLangage(string $code, string $langage): string
    {
        if (in_array($langage, ['php', 'javascript', 'java'], true)) {
            $code = $this->supprimerCommentairesBloc($code);
            $code = $this->supprimerCommentairesLigneDoubleSlash($code);
            $code = $this->supprimerCommentairesLigneDiese($code);

            return $code;
        }

        if ($langage === 'python') {
            $code = $this->supprimerCommentairesDocstringPython($code);
            $code = $this->supprimerCommentairesLigneDiese($code);

            return $code;
        }

        return $code;
    }

    private function supprimerCommentairesBloc(string $code): string
    {
        return (string) preg_replace('/\/\*.*?\*\//s', '', $code);
    }

    private function supprimerCommentairesLigneDoubleSlash(string $code): string
    {
        $lignes = explode("\n", $code);

        foreach ($lignes as $index => $ligne) {
            $positionCommentaire = strpos($ligne, '//');

            if ($positionCommentaire !== false) {
                $lignes[$index] = substr($ligne, 0, $positionCommentaire);
            }
        }

        return implode("\n", $lignes);
    }

    private function supprimerCommentairesLigneDiese(string $code): string
    {
        $lignes = explode("\n", $code);

        foreach ($lignes as $index => $ligne) {
            $positionCommentaire = strpos($ligne, '#');

            if ($positionCommentaire !== false) {
                $lignes[$index] = substr($ligne, 0, $positionCommentaire);
            }
        }

        return implode("\n", $lignes);
    }

    private function supprimerCommentairesDocstringPython(string $code): string
    {
        $code = (string) preg_replace('/""".*?"""/s', '', $code);

        return (string) preg_replace("/'''.*?'''/s", '', $code);
    }

    private function reduireEspacesInutiles(string $code): string
    {
        $lignes = explode("\n", $code);
        $lignesNettoyees = [];

        foreach ($lignes as $ligne) {
            $ligneNettoyee = (string) preg_replace('/[ \t]+/', ' ', trim($ligne));

            if ($ligneNettoyee === '') {
                continue;
            }

            $lignesNettoyees[] = $ligneNettoyee;
        }

        return implode("\n", $lignesNettoyees);
    }

    private function tokeniserCode(string $codeNettoye, string $langage): array
    {
        $elements = $this->extraireElementsTokenisables($codeNettoye);
        $tokens = [];

        foreach ($elements as $element) {
            $token = $this->convertirElementEnToken($element, $langage);

            if ($token === null) {
                continue;
            }

            $tokens[] = $token;
        }

        return $tokens;
    }

    private function extraireElementsTokenisables(string $code): array
    {
        $motif = '/"(?:\\\\.|[^"\\\\])*"|\'(?:\\\\.|[^\'\\\\])*\'|`(?:\\\\.|[^`\\\\])*`|\b\d+(?:\.\d+)?\b|\b[A-Za-z_][A-Za-z0-9_]*\b|[=+\-*\/(){};:]/';

        preg_match_all($motif, $code, $correspondances);

        return $correspondances[0] ?? [];
    }

    private function convertirElementEnToken(string $element, string $langage): ?string
    {
        if ($this->estUneChaine($element)) {
            return 'STRING';
        }

        if ($this->estUnNombre($element)) {
            return 'NUMBER';
        }

        if ($this->estUnSymboleConserve($element)) {
            return $element;
        }

        if ($this->estUnMotCle($element, $langage)) {
            return 'KEYWORD';
        }

        if ($this->estUnIdentifiant($element)) {
            return 'IDENTIFIER';
        }

        return null;
    }

    private function estUneChaine(string $element): bool
    {
        return (bool) preg_match('/^("(?:\\\\.|[^"\\\\])*"|\'(?:\\\\.|[^\'\\\\])*\'|`(?:\\\\.|[^`\\\\])*`)$/', $element);
    }

    private function estUnNombre(string $element): bool
    {
        return (bool) preg_match('/^\d+(?:\.\d+)?$/', $element);
    }

    private function estUnSymboleConserve(string $element): bool
    {
        return in_array($element, ['=', '+', '-', '*', '/', '(', ')', '{', '}', ';', ':'], true);
    }

    private function estUnMotCle(string $element, string $langage): bool
    {
        return in_array($element, self::MOTS_CLES_LANGAGES[$langage] ?? [], true);
    }

    private function estUnIdentifiant(string $element): bool
    {
        return (bool) preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $element);
    }

    private function genererKgrammes(array $tokens, int $taille = 5): array
    {
        if (count($tokens) < $taille) {
            return [];
        }

        $kgrammes = [];
        $dernierIndexDepart = count($tokens) - $taille;

        for ($index = 0; $index <= $dernierIndexDepart; $index++) {
            $kgrammes[] = array_slice($tokens, $index, $taille);
        }

        return $kgrammes;
    }

    private function convertirKgrammesEnTexte(array $kgrammes): string
    {
        $lignes = [];

        foreach ($kgrammes as $kgramme) {
            $lignes[] = $this->convertirKgrammeEnTexte($kgramme);
        }

        return implode("\n", $lignes);
    }

    private function convertirKgrammeEnTexte(array $kgramme): string
    {
        return implode(' ', $kgramme);
    }

    private function hacherKgrammes(array $kgrammes): array
    {
        $hachages = [];

        foreach ($kgrammes as $kgramme) {
            $texteKgramme = $this->convertirKgrammeEnTexte($kgramme);
            $hachages[] = sprintf('%u', crc32($texteKgramme));
        }

        return $hachages;
    }

    private function convertirHachagesEnTexte(array $hachages): string
    {
        return implode("\n", $hachages);
    }

    private function construireFenetres(array $hachages, int $tailleFenetre = 4): array
    {
        if (count($hachages) < $tailleFenetre) {
            return [];
        }

        $fenetres = [];
        $dernierIndexDepart = count($hachages) - $tailleFenetre;

        for ($index = 0; $index <= $dernierIndexDepart; $index++) {
            $fenetres[] = array_slice($hachages, $index, $tailleFenetre);
        }

        return $fenetres;
    }

    private function convertirFenetresEnTexte(array $fenetres): string
    {
        $lignes = [];

        foreach ($fenetres as $fenetre) {
            $lignes[] = implode(' | ', $fenetre);
        }

        return implode("\n", $lignes);
    }

    private function selectionnerEmpreintes(array $fenetres): array
    {
        $empreintes = [];

        foreach ($fenetres as $fenetre) {
            if ($fenetre === []) {
                continue;
            }

            $empreintes[] = min($fenetre);
        }

        return $empreintes;
    }

    private function convertirEmpreintesEnTexte(array $empreintes): string
    {
        return implode("\n", $empreintes);
    }

    private function limiterApercu(string $contenu, int $limite = 4000): string
    {
        if (strlen($contenu) <= $limite) {
            return $contenu;
        }

        return substr($contenu, 0, $limite);
    }
}
