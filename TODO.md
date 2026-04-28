# TODO - MVP Detection de plagiat

## Etat actuel

### Deja en place

- Upload d une soumission ZIP par etudiant et par examen
- Stockage des ZIP via `Storage`
- Page professeur de comparaison avec :
  - selection `Soumission A`
  - selection `Soumission B`
  - choix de methode `Jaccard`
- Service `PlagiarismChecker`
- Verification de presence des ZIP
- Extraction des deux archives
- Scan recursif des fichiers
- Ignorance des dossiers :
  - `node_modules`
  - `vendor`
  - `.git`
  - `storage`
  - `build`
  - `dist`
- Filtrage des langages supportes :
  - PHP
  - JavaScript
  - Python
  - Java
- Affichage du contenu brut des fichiers retenus sur la page de comparaison

### Pas encore fait

- Aucun vrai calcul Jaccard
- Aucun Winnowing
- Aucun Job d analyse
- Aucun stockage du resultat de comparaison lance depuis la page de comparaison
- Aucun nettoyage de code
- Aucune tokenization
- Aucun k-gramme
- Aucun score final de similarite
- Aucun niveau `faible / moyen / eleve / tres suspect`
- Aucun test unitaire utile sur les calculs

---

## Priorite 1 - Reorganiser le service proprement

Objectif : separer clairement le pipeline commun et les deux methodes.

### A faire

- [ ] Renommer et reorganiser `PlagiarismChecker` avec des fonctions claires en francais
- [ ] Ajouter deux points d entree publics :
  - [ ] `faireJaccard(...)`
  - [ ] `faireWinnowing(...)`
- [ ] Extraire les petites fonctions privees du pipeline commun :
  - [ ] `preparerSoumission(...)`
  - [ ] `recupererCheminZip(...)`
  - [ ] `extraireArchive(...)`
  - [ ] `scannerFichiersProjet(...)`
  - [ ] `lireFichiersProjet(...)`
  - [ ] `nettoyerCode(...)`
  - [ ] `tokeniserCode(...)`
  - [ ] `genererKgrammes(...)`

### Notes

- Le controleur ne doit pas contenir la logique metier
- Le service doit devenir le seul endroit pour le pipeline de comparaison

---

## Priorite 2 - Terminer la methode Jaccard

Objectif : obtenir un vrai score `%` a partir de deux soumissions.

### Etapes du pipeline

- [ ] Nettoyer le code lu depuis les fichiers
  - [ ] normaliser les sauts de ligne
  - [ ] supprimer les commentaires simples
  - [ ] normaliser les espaces
- [ ] Tokeniser le code selon les regles du sujet
  - [ ] `STRING`
  - [ ] `NUMBER`
  - [ ] `KEYWORD`
  - [ ] `IDENTIFIER`
  - [ ] conserver les symboles demandés
- [ ] Gerer une liste minimale de keywords par langage
  - [ ] PHP
  - [ ] JavaScript
  - [ ] Python
  - [ ] Java
- [ ] Generer les k-grammes avec `k = 5`
- [ ] Construire les ensembles de k-grammes
- [ ] Comparer seulement les fichiers du meme langage
- [ ] Calculer :
  - [ ] intersection
  - [ ] union
  - [ ] score Jaccard en pourcentage
- [ ] Retourner un resultat structure avec :
  - [ ] soumission A
  - [ ] soumission B
  - [ ] methode
  - [ ] score
  - [ ] details par langage si utile

### Fonctions a prevoir

- [ ] `construireEnsembleKgrammes(...)`
- [ ] `calculerIntersection(...)`
- [ ] `calculerUnion(...)`
- [ ] `calculerSimilariteJaccard(...)`

---

## Priorite 3 - Affichage du resultat Jaccard

Objectif : transformer la page actuelle en vrai ecran de resultat.

### A faire

- [ ] Afficher le score global `%`
- [ ] Afficher la methode utilisee
- [ ] Afficher le niveau :
  - [ ] `0-30% -> faible`
  - [ ] `31-60% -> moyen`
  - [ ] `61-80% -> eleve`
  - [ ] `81-100% -> tres suspect`
- [ ] Afficher au moins un resume simple :
  - [ ] nombre de fichiers retenus
  - [ ] nombre de tokens
  - [ ] nombre de k-grammes
  - [ ] taille de l intersection
  - [ ] taille de l union

### Option utile

- [ ] Garder un mode "aperçu technique" pour voir le brut
- [ ] Ajouter un mode "resultat synthétique" pour le score

---

## Priorite 4 - Stocker les resultats

Objectif : alimenter les tables deja presentes.

### A faire

- [ ] Enregistrer un `PlagiarismResult` depuis la comparaison
- [ ] Ordonner les paires proprement pour eviter les doublons
- [ ] Remplir `similarity_score`
- [ ] Remplir `status`
- [ ] Remplir `details` en JSON
- [ ] Decider si `matching_fingerprint_count` reste `null` pour Jaccard ou si on y met une valeur equivalente

### Pour plus tard

- [ ] Decider si on stocke aussi les tokens ou k-grammes
- [ ] Decider si on reutilise `fingerprints` uniquement pour Winnowing

---

## Priorite 5 - Ajouter la queue

Objectif : sortir le calcul hors de la requete HTTP.

### A faire

- [ ] Creer `AnalyzePlagiarismJob`
- [ ] Faire lancer le Job depuis le controleur de comparaison
- [ ] Deplacer l appel au service dans le Job
- [ ] Mettre a jour le statut pendant l analyse
- [ ] Gérer les erreurs d analyse proprement

### Infrastructure

- [ ] Verifier si la table `jobs` existe
- [ ] Si besoin, ajouter la migration `jobs`
- [ ] Configurer `QUEUE_CONNECTION=database` si on veut une vraie queue
- [ ] Tester `php artisan queue:work`

---

## Priorite 6 - Nettoyage des fichiers temporaires

Objectif : ne pas laisser trainer les extractions.

### A faire

- [ ] Supprimer les dossiers extraits apres traitement termine
- [ ] Decider si on garde temporairement certains apercus pour debug
- [ ] Nettoyer aussi en cas d erreur

---

## Priorite 7 - Methode Winnowing

Objectif : ajouter la deuxieme methode sans casser Jaccard.

### A faire

- [ ] Ajouter `faireWinnowing(...)`
- [ ] Reutiliser le pipeline commun :
  - [ ] nettoyage
  - [ ] tokenization
  - [ ] k-grammes
- [ ] Hacher les k-grammes avec `crc32`
- [ ] Construire les fenetres de taille `4`
- [ ] Selectionner les minima
- [ ] Construire les empreintes
- [ ] Comparer les empreintes avec une logique de type Jaccard
- [ ] Retourner un score en pourcentage

### Fonctions a prevoir

- [ ] `hacherKgrammes(...)`
- [ ] `construireFenetres(...)`
- [ ] `selectionnerEmpreintes(...)`
- [ ] `calculerSimilariteEmpreintes(...)`

---

## Priorite 8 - Rapports et details

Objectif : rendre les ecrans `reports` utiles pour de vrai.

### A faire

- [ ] Brancher les vrais resultats sur `teacher/reports/index`
- [ ] Remplir `teacher/reports/show` avec de vraies donnees
- [ ] Afficher au moins :
  - [ ] score
  - [ ] methode
  - [ ] fichiers compares
  - [ ] resume technique
- [ ] Plus tard, eventuellement afficher des extraits correspondants

---

## Priorite 9 - Tests

Objectif : securiser les calculs avant de complexifier la logique.

### Tests unitaires a ajouter

- [ ] `tests/Unit/PlagiarismCheckerTest.php`
- [ ] test generation k-grammes sur cas simple
- [ ] test k-grammes si moins de `k` tokens
- [ ] test similarite Jaccard sur ensembles identiques
- [ ] test similarite Jaccard sur intersection vide
- [ ] test similarite Jaccard sur recouvrement partiel
- [ ] test tokenization simple par langage
- [ ] plus tard, tests Winnowing

### Tests feature utiles

- [ ] test upload d un ZIP valide
- [ ] test refus d un fichier non ZIP
- [ ] test comparaison avec deux soumissions identiques interdite
- [ ] test page de comparaison avec moins de deux soumissions

---

## Ajustements de code a garder en tete

- [ ] Supprimer ou remplacer `prepareJaccardSources(...)` quand `faireJaccard(...)` sera pret
- [ ] Supprimer la dependance a `App\Services\Service` si elle ne sert plus
- [ ] Verifier si les apercus complets dans la vue ne rendent pas la page trop lourde
- [ ] Uniformiser les textes et l encodage des vues

---

## Ordre conseille pour la suite

1. Reorganiser `PlagiarismChecker` avec les fonctions en francais
2. Ajouter `nettoyerCode(...)`
3. Ajouter `tokeniserCode(...)`
4. Ajouter `genererKgrammes(...)`
5. Terminer `faireJaccard(...)`
6. Afficher le vrai score
7. Sauvegarder le resultat
8. Passer le traitement dans un Job
9. Ajouter Winnowing
10. Ecrire les tests unitaires
