<?php


require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../src/Reservation.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).
Flight::route('POST /reserver', function () {
    $data = Flight::request()->data;
    $pdo = Database::connexion();

    $resa = new Reservation();
    $erreur = $resa->ajouter(
        (string) $data->client,
        (string) $data->menu,
        (int) $data->couverts,
        (string) $data->date_debut,
        (string) $data->date_fin,
        (string) $data->date_jour,
        0
    );

    if ($erreur !== null) {
        Flight::render('accueil', [
            'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
            'menus' => $resa->menus(),
            'message' => $erreur,
            'type' => 'erreur',
            'saisie' => $data->getData(),
            'dateJour' => '2026-03-02',
        ]);

        return;
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $resa->menus(),
        'message' => 'Réservation enregistrée avec succès.',
        'type' => 'insertion avec succes',
        'saisie' => [],
        'dateJour' => '2026-03-02',
    ]);
});

Flight::start();
