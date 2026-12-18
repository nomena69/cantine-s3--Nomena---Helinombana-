<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/Reservation.php';

use App\Database;
use App\Reservation;

Flight::set('flight.views.path', __DIR__ . '/../views');

Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY id ASC')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $resa = new Reservation($pdo);

    $data      = Flight::request()->data;
    $client    = (string) ($data->client ?? '');
    $menu      = (string) ($data->menu ?? '');
    $couverts  = (int) ($data->couverts ?? 0);
    $dateDebut = trim((string) ($data->date_debut ?? ''));
    $dateFin   = trim((string) ($data->date_fin ?? ''));
    $dateJour  = trim((string) ($data->date_jour ?? '2026-03-02'));

    if ($dateJour === '') {
        $dateJour = '2026-03-02';
    }

    $resultat = $resa->inserer($client, $menu, $couverts, $dateDebut, $dateFin, $dateJour);

    $type = 'erreur';
    $saisie = [
        'client'     => $client,
        'menu'       => $menu,
        'couverts'   => (string) ($data->couverts ?? ''),
        'date_debut' => $dateDebut,
        'date_fin'   => $dateFin,
    ];

    if ($resultat['ok']) {
        $type = 'succes';
        $saisie = [];
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY id ASC')->fetchAll(),
        'menus'        => $resa->menus(),
        'message'      => $resultat['message'],
        'type'         => $type,
        'saisie'       => $saisie,
        'dateJour'     => $dateJour,
    ]);
});

Flight::start();
