<?php

function verifierDates($dateDebut, $dateFin)
{
    // Vérifier le format et l'existence des dates
    $debut = DateTime::createFromFormat('!Y-m-d', $dateDebut);
    $fin = DateTime::createFromFormat('!Y-m-d', $dateFin);

    if ($debut === false || $fin === false) {
        return false;
    }

    if ($debut->format('Y-m-d') !== $dateDebut ||
        $fin->format('Y-m-d') !== $dateFin) {
        return false;
    }

    // Calculer l'écart en jours
    $ecart = (int) $debut->diff($fin)->format('%r%a');

    // Vérifier l'ordre des dates et la durée maximale de 5 jours
    if ($ecart < 0 || $ecart > 4) {
        return false;
    }

    return true;
}

// Tests
echo "Test 1 : ";
var_dump(verifierDates('2026-03-02', '2026-03-02'));

echo "Test 2 : ";
var_dump(verifierDates('2026-03-02', '2026-03-06'));

echo "Test 3 : ";
var_dump(verifierDates('2026-03-02', '2026-03-07'));

echo "Test 4 : ";
var_dump(verifierDates('2026-03-10', '2026-03-02'));

echo "Test 5 : ";
var_dump(verifierDates('2026-02-30', '2026-03-02'));

echo "Test 6 : ";
var_dump(verifierDates('02-03-2026', '06-03-2026'));