<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;

final class ControllerReservation
{
	function verifierDates(string $dateDebut, string $dateFin): bool{
		// Vérifier que les dates existent vraiment
		$debut = DateTime::createFromFormat('!Y-m-d', $dateDebut);
		$fin = DateTime::createFromFormat('!Y-m-d', $dateFin);

		if (
			$debut === false
			|| $fin === false
			|| $debut->format('Y-m-d') !== $dateDebut
			|| $fin->format('Y-m-d') !== $dateFin
		) {
			return false;
		}

		// Calculer l'écart en jours
		$ecart = (int) $debut->diff($fin)->format('%r%a');

		// Vérifier l'ordre des dates
		if ($ecart < 0) {
			return false;
		}

		// Vérifier la durée maximale de 5 jours
		$nombreJours = $ecart + 1;

		if ($nombreJours > 5) {
			return false;
		}

		return true;
	}
}
