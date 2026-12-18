<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use PDO;

final class Prix
{
    public const SEUIL_GRAND_GROUPE = 100;
    public const PALIER_ARRONDI     = 100;

    public function __construct(private readonly PDO $pdo)
    {
    }

    public function prixMenu(string $codeMenu): ?int
    {
        $stmt = $this->pdo->prepare('SELECT prix FROM menus WHERE code = :code LIMIT 1');
        $stmt->execute([':code' => $codeMenu]);
        $prix = $stmt->fetchColumn();

        if ($prix === false) {
            return null;
        }

        return (int) $prix;
    }

    public function nombreJours(string $dateDebut, string $dateFin): int
    {
        $debut = DateTimeImmutable::createFromFormat('!Y-m-d', $dateDebut);
        $fin   = DateTimeImmutable::createFromFormat('!Y-m-d', $dateFin);

        if ($debut === false || $fin === false || $fin < $debut) {
            return 0;
        }

        return (int) $debut->diff($fin)->days + 1;
    }

    public function ecartJours(string $dateJour, string $dateDebut): int
    {
        $jour  = DateTimeImmutable::createFromFormat('!Y-m-d', $dateJour);
        $debut = DateTimeImmutable::createFromFormat('!Y-m-d', $dateDebut);

        if ($jour === false || $debut === false) {
            return 0;
        }

        return (int) $jour->diff($debut)->format('%r%a');
    }

    public function calculerBase(int $repas, int $prixUnitaire): int
    {
        return $repas * $prixUnitaire;
    }

    /**
     * R5 : majoration express de 10 % si l'écart est entre 2 et 4 jours.
     */
    public function appliquerMajorationR5(int $base, int $ecart): int
    {
        if ($ecart >= 2 && $ecart <= 4) {
            return $base + intdiv($base * 10, 100);
        }

        return $base;
    }

    /**
     * R6 : remise grand groupe de 10 % si repas >= 100.
     */
    public function appliquerRemiseR6(int $montantApresR5, int $repas): int
    {
        if ($repas >= self::SEUIL_GRAND_GROUPE) {
            return $montantApresR5 - intdiv($montantApresR5 * 10, 100);
        }

        return $montantApresR5;
    }

    /**
     * R7 : arrondi à la centaine d'Ariary supérieure (un montant déjà rond ne change pas).
     */
    public function arrondirR7(int $montant): int
    {
        $palier = self::PALIER_ARRONDI;

        return intdiv($montant + $palier - 1, $palier) * $palier;
    }

    /**
     * @return array{
     *   repas: int,
     *   ecart: int,
     *   prix_unitaire: int,
     *   base: int,
     *   apres_r5: int,
     *   apres_r6: int,
     *   montant: int
     * }
     */
    public function calculerDetail(
        string $menu,
        int $couverts,
        string $dateDebut,
        string $dateFin,
        string $dateJour
    ): array {
        $prixUnitaire = $this->prixMenu($menu) ?? 0;
        $jours        = $this->nombreJours($dateDebut, $dateFin);
        $repas        = $couverts * $jours;
        $ecart        = $this->ecartJours($dateJour, $dateDebut);

        $base     = $this->calculerBase($repas, $prixUnitaire);
        $apresR5  = $this->appliquerMajorationR5($base, $ecart);
        $apresR6  = $this->appliquerRemiseR6($apresR5, $repas);
        $montant  = $this->arrondirR7($apresR6);

        return [
            'repas'         => $repas,
            'ecart'         => $ecart,
            'prix_unitaire' => $prixUnitaire,
            'base'          => $base,
            'apres_r5'      => $apresR5,
            'apres_r6'      => $apresR6,
            'montant'       => $montant,
        ];
    }

    public function calculer(
        string $menu,
        int $couverts,
        string $dateDebut,
        string $dateFin,
        string $dateJour
    ): int {
        return $this->calculerDetail($menu, $couverts, $dateDebut, $dateFin, $dateJour)['montant'];
    }
}