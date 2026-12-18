<?php

declare(strict_types=1);

namespace App;

use DateTime;

final class ControllerPrix
{
  function calculerPrixR5($couverts, $nombreJours, $prixCouvert, $ecart)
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

function calculerPrixR6($montant, $couverts, $nombreJours)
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

function calculerPrixR7($montant)
{
    return intdiv($montant + 99, 100) * 100;
}

}
