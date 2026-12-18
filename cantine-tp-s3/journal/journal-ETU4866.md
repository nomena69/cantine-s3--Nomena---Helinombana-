# Journal de travail : ETU<numéro>

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU<numéro>.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** : RAJAONSON Nomena Frédéric
- **Numéro d'étudiant** : ETU4866
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/nomena69/cantine-s3--Nomena---Helinombana-.git
- **Binôme** : RAZAFINDRALAMBO Tafita Helinombana Mahay (ETU4866)

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 18-12-2026 | R3, R4 | 84695aa | N1-10, N1-15, N1-16, N1-17, N1-18, N1-19, N1-20, N1-21, N1-22, N1-23, N1-24 | B = relu, A = remarque |
| 18-12-2026 | R5,R6,R7 | 9700289| N2-01, N2-02, N2-03, N2-04, N2-05, N2-06, N2-07, N2-08, N2-09 | B = relu, A = remarque |
| | | | | |

## Difficultés rencontrées

(Un problème, la cause trouvée, la solution.)
- Difficulté 1
    - Problème : Tester tous les cas possibles de règles.
    - Cause : Trop long
    - Solution : Demander de l'aide à l'IA

## Apprentissages

(Deux ou trois phrases : une notion maintenant comprise, une erreur à ne plus faire.)
- Maintenant j'ai mieux compris pourquoi il faut bien séparer le fichier qui gère la base (Reservation.php) et le fichier des routes (index.php), au lieu de tout mélanger au même endroit. L'erreur que je ne veux plus faire c'est d'oublier le use App\Reservation;, de mettre Flight::render() directement dans la classe ou d'oublier de renvoyer le vrai message d'erreur à la page quand une règle refuse la réservation