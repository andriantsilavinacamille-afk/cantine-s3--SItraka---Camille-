<?php

declare(strict_types=1);

namespace App;

final class ControllerPrix
{
    // R5 : Calcul du prix avec majoration express
    public static function calculerPrixR5($couverts, $nombreJours, $prixCouvert, $ecart)
    {
        // Calculer le nombre total de repas
        $repas = $couverts * $nombreJours;

        // Calculer le prix de base
        $prixBase = $repas * $prixCouvert;

        // Appliquer la majoration express de 10 %
        if ($ecart >= 2 && $ecart <= 4) {
            $majoration = intdiv($prixBase * 10, 100);
        } else {
            $majoration = 0;
        }

        return $prixBase + $majoration;
    }

    // R6 : Calcul du prix avec remise grand groupe
    public static function calculerPrixR6($montant, $couverts, $nombreJours)
    {
        // Calculer le nombre total de repas
        $repas = $couverts * $nombreJours;

        // Appliquer la remise de 10 %
        if ($repas >= 100) {
            $remise = intdiv($montant * 10, 100);
        } else {
            $remise = 0;
        }

        return $montant - $remise;
    }

    // R7 : Arrondir le montant à la centaine supérieure
    public static function calculerPrixR7($montant)
    {
        return intdiv($montant + 99, 100) * 100;
    }
}