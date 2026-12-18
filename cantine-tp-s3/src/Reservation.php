<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use PDO;

final class Reservation
{
    public const CAPACITE_MAX = 120;

    public function __construct(private readonly PDO $pdo)
    {
    }

    public function menus(): array
    {
        $stmt = $this->pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix');

        return $stmt->fetchAll();
    }

    public function verifierClient(string $client): ?string
    {
        $client = trim($client);
        $longueur = mb_strlen($client);

        if ($longueur < 1 || $longueur > 40) {
            return 'Le nom du client doit contenir entre 1 et 40 caractères.';
        }

        return null;
    }

    public function verifierCouverts(int $couverts): ?string
    {
        if ($couverts < 1 || $couverts > 50) {
            return 'Le nombre de couverts par jour doit être un entier entre 1 et 50.';
        }

        return null;
    }

    public function verifierMenu(string $menu): ?string
    {
        $stmt = $this->pdo->prepare('SELECT code FROM menus WHERE code = :code LIMIT 1');
        $stmt->execute([':code' => $menu]);

        if ($stmt->fetchColumn() === false) {
            return 'Le menu sélectionné est introuvable.';
        }

        return null;
    }

    public function verifierR2(string $dateDebut, string $dateFin): ?string{
        $dtDebut = DateTimeImmutable::createFromFormat('!Y-m-d', $dateDebut);
        $dtFin   = DateTimeImmutable::createFromFormat('!Y-m-d', $dateFin);

        if ($dtDebut === false || $dtFin === false || $dtDebut->format('Y-m-d') !== $dateDebut || $dtFin->format('Y-m-d') !== $dateFin) {
            return 'R2 : Les dates doivent être au format AAAA-MM-JJ et exister réellement.';
        }

        if ($dtFin < $dtDebut) {
            return 'R2 : La date de fin ne peut pas être antérieure à la date de début.';
        }

        $dureeJours = (int) $dtDebut->diff($dtFin)->days + 1;

        if ($dureeJours > 5) {
            return "R2 : La durée maximale est de 5 jours (demandé : {$dureeJours} jours).";
        }

        return null;
    }

    public function ajouter(
        string $client,
        string $menu,
        int $couverts,
        string $dateDebut,
        string $dateFin,
        string $dateReservation,
        int $montant = 0
    ): ?string {
        $erreurClient = $this->verifierClient($client);
        if ($erreurClient !== null) {
            return $erreurClient;
        }

        $erreurCouverts = $this->verifierCouverts($couverts);
        if ($erreurCouverts !== null) {
            return $erreurCouverts;
        }

        $erreurMenu = $this->verifierMenu($menu);
        if ($erreurMenu !== null) {
            return $erreurMenu;
        }

        $client = trim($client);

        $sql = 'INSERT INTO reservations (
                    client, menu, couverts, date_debut, date_fin,
                    montant, statut, date_reservation, date_annulation, remboursement
                ) VALUES (
                    :client, :menu, :couverts, :date_debut, :date_fin,
                    :montant, :statut, :date_reservation, NULL, 0
                )';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':client'           => $client,
            ':menu'             => $menu,
            ':couverts'         => $couverts,
            ':date_debut'       => $dateDebut,
            ':date_fin'         => $dateFin,
            ':montant'          => $montant,
            ':statut'           => 'confirmee',
            ':date_reservation' => $dateReservation,
        ]);

        return null;
    }

    public function verifierR3(string $dateDebut, string $dateJour): ?string
    {
        $dtDebut = DateTimeImmutable::createFromFormat('!Y-m-d', $dateDebut);
        $dtJour  = DateTimeImmutable::createFromFormat('!Y-m-d', $dateJour);

        if ($dtDebut === false || $dtJour === false) {
            return 'R3 : Format de date invalide pour le délai de préparation.';
        }

        $ecart = (int) $dtJour->diff($dtDebut)->format('%r%a');

        if ($ecart === 0) {
            return 'R3 : Refusé — début le jour même (0 jour d’écart, minimum 2 jours requis).';
        }

        if ($ecart === 1) {
            return 'R3 : Refusé — début demain (1 jour d’écart, minimum 2 jours requis).';
        }

        if ($ecart < 0) {
            return "R3 : Refusé — la date de début est déjà passée (écart de {$ecart} jour(s)).";
        }

        if ($ecart < 2) {
            return 'R3 : Refusé — le premier jour doit être au moins 2 jours après la date du jour.';
        }

        return null;
    }

    public function couvertsConfirmesPourJour(string $jour): int
    {
        $sql = "SELECT COALESCE(SUM(couverts), 0)
                FROM reservations
                WHERE statut = 'confirmee'
                  AND date_debut <= :jour
                  AND date_fin >= :jour";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':jour' => $jour]);

        return (int) $stmt->fetchColumn();
    }

    public function verifierJourR4(string $jour, int $couvertsDemandes): ?string
    {
        $dejaReserves = $this->couvertsConfirmesPourJour($jour);
        $total        = $dejaReserves + $couvertsDemandes;
        $restant      = max(0, self::CAPACITE_MAX - $dejaReserves);

        if ($total <= self::CAPACITE_MAX) {
            return null;
        }

        if ($dejaReserves === 0) {
            return "R4 : Refusé le {$jour} — aucun couvert déjà réservé, mais {$couvertsDemandes} dépasse " . self::CAPACITE_MAX . '.';
        }

        if ($restant === 0) {
            return "R4 : Refusé le {$jour} — journée déjà complète (" . self::CAPACITE_MAX . "/120), impossible d'ajouter {$couvertsDemandes} couvert(s).";
        }

        if ($total === self::CAPACITE_MAX + 1) {
            return "R4 : Refusé le {$jour} — 1 couvert de trop ({$dejaReserves} + {$couvertsDemandes} = {$total}).";
        }

        return "R4 : Refusé le {$jour} — {$dejaReserves} confirmés + {$couvertsDemandes} demandés = {$total} (reste {$restant} place(s)).";
    }

    public function verifierPeriodeR4(string $dateDebut, string $dateFin, int $couvertsDemandes): ?string
    {
        $courant = DateTimeImmutable::createFromFormat('!Y-m-d', $dateDebut);
        $fin     = DateTimeImmutable::createFromFormat('!Y-m-d', $dateFin);

        if ($courant === false || $fin === false) {
            return 'R4 : Période invalide pour vérifier la disponibilité.';
        }

        if ($fin < $courant) {
            return 'Date de fin invalide : elle doit être supérieure ou égale à la date de début.';
        }

        $jourIndex = 0;

        while ($courant <= $fin) {
            $jourIndex++;
            $jourStr = $courant->format('Y-m-d');
            $erreur  = $this->verifierJourR4($jourStr, $couvertsDemandes);

            if ($erreur !== null) {
                if ($dateDebut === $dateFin) {
                    return $erreur;
                }

                return "{$erreur} [jour {$jourIndex} de la période {$dateDebut} → {$dateFin}].";
            }

            $courant = $courant->modify('+1 day');
        }

        return null;
    }

    /**
     * @return array{ok: bool, message: string, id?: int}
     */
    public function inserer(
        string $client,
        string $menu,
        int $couverts,
        string $dateDebut,
        string $dateFin,
        string $dateJour
    ): array {
        $erreurClient = $this->verifierClient($client);
        if ($erreurClient !== null) {
            return ['ok' => false, 'message' => $erreurClient];
        }

        $erreurCouverts = $this->verifierCouverts($couverts);
        if ($erreurCouverts !== null) {
            return ['ok' => false, 'message' => $erreurCouverts];
        }

        $erreurMenu = $this->verifierMenu($menu);
        if ($erreurMenu !== null) {
            return ['ok' => false, 'message' => $erreurMenu];
        }

        $erreurR2 = $this->verifierR2($dateDebut, $dateFin);
        if ($erreurR2 !== null) {
            return ['ok' => false, 'message' => $erreurR2];
        }

        $erreurR3 = $this->verifierR3($dateDebut, $dateJour);
        if ($erreurR3 !== null) {
            return ['ok' => false, 'message' => $erreurR3];
        }

        $erreurR4 = $this->verifierPeriodeR4($dateDebut, $dateFin, $couverts);
        if ($erreurR4 !== null) {
            return ['ok' => false, 'message' => $erreurR4];
        }

        $prixModel  = new Prix($this->pdo);
        $detailPrix = $prixModel->calculerDetail($menu, $couverts, $dateDebut, $dateFin, $dateJour);
        $montant    = $detailPrix['montant'];

        $sql = "INSERT INTO reservations
                    (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation, date_annulation, remboursement)
                VALUES
                    (:client, :menu, :couverts, :date_debut, :date_fin, :montant, 'confirmee', :date_reservation, NULL, 0)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':client'           => trim($client),
            ':menu'             => $menu,
            ':couverts'         => $couverts,
            ':date_debut'       => $dateDebut,
            ':date_fin'         => $dateFin,
            ':montant'          => $montant,
            ':date_reservation' => $dateJour,
        ]);

        $montantFormate = number_format($montant, 0, '', ' ');

        return [
            'ok'      => true,
            'message' => "Réservation enregistrée avec succès — montant : {$montantFormate} Ar.",
            'id'      => (int) $this->pdo->lastInsertId(),
            'montant' => $montant,
        ];
    }
}
