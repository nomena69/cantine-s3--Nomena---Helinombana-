<?php

use App\Database;

class Reservation
{
    public function menus(){

            $db = Database::connexion();
            $stmt = $db->query('SELECT code, libelle, prix FROM menus ORDER BY prix');

            return $stmt->fetchAll();
        }

    public function ajouter($client,$menu,$couverts,$dateDebut,$dateFin,$dateReservation,$montant = 0){
        $client = trim($client);
        $longueur = mb_strlen($client);

        if ($longueur < 1 || $longueur > 40) {
            return 'Le nom du client doit contenir entre 1 et 40 caractères.';
        }

        if ($couverts < 1 || $couverts > 50) {
            return 'Le nombre de couverts par jour doit être un entier entre 1 et 50.';
        }

        $db = Database::connexion();

        $stmtMenu = $db->prepare('SELECT code FROM menus WHERE code = :code LIMIT 1');
        $stmtMenu->execute([':code' => $menu]);
        if ($stmtMenu->fetchColumn() === false) {
            return 'Le menu sélectionné est introuvable.';
        }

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

        return null;
    }

}
