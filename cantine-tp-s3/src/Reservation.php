<?php

use App\Database;

class Reservation
{
    public function ajouter(
        string $client,
        string $menu,
        int $couverts,
        string $dateDebut,
        string $dateFin,
        string $dateReservation,
        int $montant = 0
    ): void {
        $db = Database::connexion();
        $sql = 'INSERT INTO reservations (
                    client, menu, couverts, date_debut, date_fin,
                    montant, statut, date_reservation, date_annulation, remboursement
                ) VALUES (
                    :client, :menu, :couverts, :date_debut, :date_fin,
                    :montant, :statut, :date_reservation, NULL, 0
                )';
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':client' => $client,
            ':menu' => $menu,
            ':couverts' => $couverts,
            ':date_debut' => $dateDebut,
            ':date_fin' => $dateFin,
            ':montant' => $montant,
            ':statut' => 'confirmee',
            ':date_reservation' => $dateReservation,
        ]);
    }
}
