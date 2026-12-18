# Journal IA : ETU<numéro>

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : RAJAONSON Nomena Frédéric 
- **Numéro d'étudiant** : ETU4866

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 18-12-2026 | Gemini | Route /reserver, les fonctions de verification des regles R3 et R4  | Gardée | Si chaque cas des règles dans l'enoncé est bien correctement testé | 84695aa |
| 2 | 18-12-2026 | Gemini | Implémente les règles de prix R5, R6 et R7 dans un nouveau modèle src/Prix.php (100 % entier avec intdiv(), PDO, DateTimeImmutable, sans flottant ni horloge serveur), en découpant chaque étape (prixMenu, nombreJours, ecartJours, calculerBase, appliquerMajorationR5, appliquerRemiseR6, arrondirR7, calculerDetail, calculer). Branche ensuite le montant calculé dans Reservation::inserer() (à la place de 0, avec affichage dans le message de succès) et ajoute seulement le require_once de Prix.php dans public/index.php, sans encore faire annuler() ni POST /annuler/@id. | Gardée | Relecture du code (Prix.php, Reservation.php, index.php) et contrôle des cas N2-01 à N2-09 (majoration, remise, arrondi à la centaine supérieure, sans round() ni flottants) | 9700289
 |
 
## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : 
    - La récupération de donnée du formulaire, l'insertion des donnés en base.
    - La fonction verifierR3()
    - Où est-ce ce que chaque route mènent et peuvent envoyer comme variables
