# Journal IA : ETU4651

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : RAZAFINDRALAMBO Tafita Helinombana Mahay
- **Numéro d'étudiant** : ETU4651

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 18/12/2026| Gemini | faire une fonction qui s'occupe de gerer les input pour qu'elles soient correcte, prenant les inputs comme argument et renvoyant des messages si probleme abvenue et null si aucun probleme, en trimant la le nom pour effacer les espaces , obtenir la longueur du nom , controler les valeurs des couverts par rapport aux donnees , faire un controle qui verifie si le menu est bien dans la base et si tout est ok , inserer les donnees dans la base , separer en plusieurs fonctions les verifications| gardee (les fonctions verifierMenu , verifierCouverts , verifierClient , inserer) | tout est confirme |f83e8be |
| 2 | 18/12/2026 | Gemini | SANS CHANGER LA STRUCTURE DES FICHIERS , NI LES REQUIRE ET LES USE ET TOUT AUTRES PREPARATIF , FAIT EN SORTE QUE CES DEUX CODES PUISSENT FONCTIONNER ENSEMBLE SANS CAUSER DES PROBLEMES COMME INTERNAL SERVER 500 ERROR , QUE LES VERIFICATIONS SOIENT CORRECTE ET ADAPTER ET CONFORMENT SANS QUE LES DEUX FICHIERS N'ENTRENT EN CONFLITS | gardee(les codes de Reservation.php et index.php) car au moment du debut du code , on avait deux routes a contenu different et deux reservation a contenus differents qui s'entre-genaient | tester tout les possibilites sur les insertions dans le site | f83e8be |
|3| 18/12/2026 | Gemini | Ajoute une fonction verifierR2(string $dateDebut, string$dateFin)(sans try/catch ni session, retournant null si OK ou un message préfixé R2) qui vérifie le format strict AAAA-MM-JJ et l'existence réelle de la date via DateTimeImmutable::createFromFormat('!Y-m-d', ...) et re-vérification format('Y-m-d'), refuse si dateFin est antérieure à dateDebut (même jour = 1 jour), vérifie une durée maximale de 5 jours bornes incluses (2026-04-27 à 2026-05-01 accepté, 2026-04-10 à 2026-04-15 refusé), et appelle-la dans inserer() avant verifierR3 et verifierPeriodeR4. |gardee (verifierR2) | tester nouvelle possibiliter | 3053bd3 |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :
La route qu'il avait proposer au debut etait en conflit avec mes routes et ceux de mon partenaire du coup j'ai du bien preciser de garder les deux fonctionnaliters des deux routes de moi et mon partenaire en appelant notemment la fonction inserer() ainsi que l'ajout des verifications de mon partenaire dans ma propre fonction inserer() pour faire un tout dans un seul fonction
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : tout ce qui concerne R1 et R2
