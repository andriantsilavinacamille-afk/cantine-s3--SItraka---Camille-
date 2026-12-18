<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;

final class ControllerReservation
{
    public static function verifierDates(string $dateDebut, string $dateFin): bool{
		// Vérifier que les dates existent vraiment
		$debut = DateTime::createFromFormat('!Y-m-d', $dateDebut);
		$fin = DateTime::createFromFormat('!Y-m-d', $dateFin);

		if ($debut === false || $fin === false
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

	public static function verifierDelaiPreparation($dateDebut, $dateJour){
		// Vérifier le format et l'existence des dates
		$debut = DateTime::createFromFormat('!Y-m-d', $dateDebut);
		$jour = DateTime::createFromFormat('!Y-m-d', $dateJour);

		if ($debut === false || $jour === false) {
			return false;
		}

		if ($debut->format('Y-m-d') !== $dateDebut ||
			$jour->format('Y-m-d') !== $dateJour) {
			return false;
		}

		// Calculer l'écart en jours
		$ecart = (int) $jour->diff($debut)->format('%r%a');

		// Vérifier le délai minimum de 2 jours
		if ($ecart < 2) {
			return false;
		}

		return true;
	}
    
    public static function checkLengthName(string $name):bool
    {
        $name = trim($name," ");
        $nameLength = strlen($name);
        if($nameLength > 40){
            return true;
        }
        return false;
    }

    public static function checkNbCouvert(string $nbCouvert): bool
    {
        $nbCouvert = trim($nbCouvert);
        if($nbCouvert === '' || !ctype_digit($nbCouvert) || str_contains($nbCouvert,",")){
            return false;
        }
        $nbCouvertInt = (int)$nbCouvert;
        return $nbCouvertInt > 0 && $nbCouvertInt <=50;
    }

    public static function checkMenuExists(string $codeMenu): bool
    {
        $pdo = Database::connexion();
        $requete = $pdo->prepare('SELECT 1 FROM menus WHERE code = :code LIMIT 1');
        $requete->execute(['code' => $codeMenu]);
        return $requete->fetchColumn() !== false;
    }

}
