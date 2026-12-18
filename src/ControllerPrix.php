<?php

declare(strict_types=1);

namespace App;

use DateTime;

final class ControllerPrix
{

    public static function calculerPrixR5($couverts, $nombreJours, $prixCouvert, $ecart){
        // Calculer le nombre total de repas
        $repas = $couverts * $nombreJours;

        // Calculer le prix de base
        $prixBase = $repas * $prixCouvert;

        // Appliquer la majoration express si nécessaire
        if ($ecart >= 2 && $ecart <= 4) {
            $majoration = intdiv($prixBase * 10, 100);
        } else {
            $majoration = 0;
        }

        // Calculer le prix après majoration
        $montant = $prixBase + $majoration;

        return $montant;
    }


}
