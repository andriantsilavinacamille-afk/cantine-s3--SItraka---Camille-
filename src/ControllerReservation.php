<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;

final class ControllerReservation
{
	public static function dateFinApresDateDebut(string $dateDebut, string $dateFin): bool
	{
		$debut = DateTimeImmutable::createFromFormat('!Y-m-d', $dateDebut);
		$fin = DateTimeImmutable::createFromFormat('!Y-m-d', $dateFin);

		if (
			$debut === false
			|| $fin === false
			|| $debut->format('Y-m-d') !== $dateDebut
			|| $fin->format('Y-m-d') !== $dateFin
		) {
			return false;
		}

		return $fin > $debut;
	}
}
