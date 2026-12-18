# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | RAZAFINDRALAMBO Tafita Helinombana Mahay | ETU4651 | Helinombana |
| Étudiant B | RAJAONSON Nomena Frédéric | ETU4866 | nomena69 |

Adresse du dépôt public : https://github.com/nomena69/cantine-s3--Nomena---Helinombana-.git

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

(Écrivez ici les choix du binôme : où se trouve chaque règle, pourquoi, les difficultés.)

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur peuvent être contournés facilement (par exemple en modifiant le code HTML ou en envoyant la requête autrement). De plus, tous les navigateurs ne se comportent pas de la même façon sur les champs « nombre » ou « date ». Il faut donc toujours vérifier les données côté serveur en PHP pour garantir qu'aucune saisie fausse n'entre dans la base.

2. Cette règle est appliquée dans la méthode couvertsConfirmesPourJour() de src/Reservation.php, grâce à la condition SQL WHERE statut = 'confirmee'. Si on l'oubliait, Mme Hanta verrait des refus de réservation alors qu'il reste des places libres : par exemple, le 2026-03-10, les 50 couverts annulés de Rasoa Hanta seraient comptés à tort avec les 80 du Collège Andohalo (soit 130), et la demande de 40 couverts (cas N1-22) serait refusée au lieu d'être acceptée.

3. Vérifier les règles dans un ordre fixe permet d'éviter les plantages et d'afficher toujours le même message clair (le premier refus s'affiche seul). Par exemple, si l'on saisit un nombre de couverts « 0 » et une date de début le « 2026-03-02 » (pour une date du jour au 2026-03-02), cela viole à la fois R1 (couverts à zéro) et R3 (début le jour même). Comme R1 est vérifiée avant R3, c'est l'erreur R1 qui s'affiche.

### Niveau 2

1. 
2. 
3. 
