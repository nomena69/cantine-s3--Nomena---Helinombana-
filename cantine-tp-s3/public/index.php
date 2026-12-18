<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Reservation;


Flight::set('flight.views.path', __DIR__ . '/../views');

Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $reservation = new Reservation($pdo);

    $data      = Flight::request()->data;
    $client    = (string) ($data->client ?? '');
    $menu      = (string) ($data->menu ?? '');
    $couverts  = (string) ($data->couverts ?? '');
    $dateDebut = trim((string) ($data->date_debut ?? ''));
    $dateFin   = trim((string) ($data->date_fin ?? ''));
    $dateJour  = trim((string) ($data->date_jour ?? '2026-03-02'));

    $resultat = $reservation->inserer($client, $menu, (int) $couverts, $dateDebut, $dateFin, $dateJour);

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus'        => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message'      => $resultat['message'],
        'type'         => $resultat['ok'] ? 'succes' : 'erreur',
        'saisie'       => $resultat['ok'] ? [] : [
            'client'     => $client,
            'menu'       => $menu,
            'couverts'   => $couverts,
            'date_debut' => $dateDebut,
            'date_fin'   => $dateFin,
        ],
        'dateJour'     => $dateJour,
    ]);
});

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

Flight::start();
