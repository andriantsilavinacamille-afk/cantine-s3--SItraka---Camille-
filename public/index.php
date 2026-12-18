<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/ControllerReservation.php';
use App\ControllerReservation;
use App\ControllerPrix;
use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});


Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();
    $client = trim((string) ($donnees['client'] ?? ''));
    $menu = (string) ($donnees['menu'] ?? '');
    $couverts = trim((string) ($donnees['couverts'] ?? ''));
    $date_debut = (string) ($donnees['date_debut'] ?? '');
    $date_fin = (string) ($donnees['date_fin'] ?? '');
    $date_jour = (string) ($donnees['date_jour'] ?? '');

    $message = '';
    $type = 'erreur';

    if (!ControllerReservation::checkLengthName($client)) {
        $message = 'R1 : Le nom doit contenir de 1 à 40 caractères.';
    } elseif (!ControllerReservation::checkNbCouvert($couverts)) {
        $message = 'R1 : Le nombre de couverts doit être un entier de 1 à 50.';
    } elseif (!ControllerReservation::checkMenuExists($menu)) {
        $message = 'R1 : Le menu choisi n’existe pas.';
    } elseif (!ControllerReservation::verifierDates($date_debut, $date_fin)) {
        $message = 'R2 : Les dates sont invalides ou la période dépasse 5 jours.';
    } elseif (!ControllerReservation::verifierDelaiPreparation($date_debut, $date_jour)) {
        $message = 'R3 : La réservation doit commencer au moins 2 jours après la date du jour.';
    } elseif (!ControllerReservation::checkDisponibilite($date_debut, $date_fin, (int) $couverts)) {
        $message = 'R4 : Il n’y a pas assez de places disponibles pour toute cette période.';
    } else {
        $pdo = Database::connexion();
        $requetePrix = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
        $requetePrix->execute(['code' => $menu]);
        $prixCouvert = (int) $requetePrix->fetchColumn();

        $debut = DateTimeImmutable::createFromFormat('!Y-m-d', $date_debut);
        $fin = DateTimeImmutable::createFromFormat('!Y-m-d', $date_fin);
        $jour = DateTimeImmutable::createFromFormat('!Y-m-d', $date_jour);
        $nombreJours = $debut->diff($fin)->days + 1;
        $ecart = (int) $jour->diff($debut)->format('%r%a');

        $montant = ControllerPrix::calculerPrixR5((int) $couverts, $nombreJours, $prixCouvert, $ecart);
        $montant = ControllerPrix::calculerPrixR6($montant, (int) $couverts, $nombreJours);
        $montant = ControllerPrix::calculerPrixR7($montant);

        $requete = $pdo->prepare(
            "INSERT INTO reservations
                (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
            VALUES
                (:client, :menu, :couverts, :date_debut, :date_fin, :montant, 'confirmee', :date_jour)"
        );
        $requete->execute([
            'client' => $client,
            'menu' => $menu,
            'couverts' => (int) $couverts,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin,
            'montant' => $montant,
            'date_jour' => $date_jour,
        ]);

        $montantAffiche = number_format($montant, 0, ',', ' ');
        $message = "Réservation enregistrée avec succès. Montant : {$montantAffiche} Ar.";
        $type = 'succes';
    }

    $pdo = Database::connexion();
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => [
            'client' => $client,
            'menu' => $menu,
            'couverts' => $couverts,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin,
        ],
        'dateJour' => $date_jour,
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    $donnees = Flight::request()->data->getData();
    $dateJour = (string) ($donnees['date_jour'] ?? '');
    $jour = DateTimeImmutable::createFromFormat('!Y-m-d', $dateJour);
    $message = '';
    $type = 'erreur';

    if (
        $jour === false
        || $jour->format('Y-m-d') !== $dateJour
        || !ctype_digit($id)
    ) {
        $message = 'R8 : La date du jour ou le numéro de réservation est invalide.';
    } else {
        $pdo = Database::connexion();
        $requete = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
        $requete->execute(['id' => $id]);
        $reservation = $requete->fetch();

        if ($reservation === false) {
            $message = 'R8 : Cette réservation n’existe pas.';
        } elseif ($reservation['statut'] === 'annulee') {
            $message = 'R8 : Cette réservation est déjà annulée.';
        } else {
            $debut = DateTimeImmutable::createFromFormat('!Y-m-d', $reservation['date_debut']);
            $ecart = $debut === false
                ? -1
                : (int) $jour->diff($debut)->format('%r%a');

            if ($ecart < 0) {
                $message = 'R8 : La réservation a déjà commencé et ne peut plus être annulée.';
            } else {
                if ($ecart >= 7) {
                    $pourcentage = 100;
                } elseif ($ecart >= 3) {
                    $pourcentage = 50;
                } else {
                    $pourcentage = 0;
                }

                $remboursement = intdiv((int) $reservation['montant'] * $pourcentage, 100);
                $miseAJour = $pdo->prepare(
                    "UPDATE reservations
                    SET statut = 'annulee', date_annulation = :date_jour, remboursement = :remboursement
                    WHERE id = :id"
                );
                $miseAJour->execute([
                    'date_jour' => $dateJour,
                    'remboursement' => $remboursement,
                    'id' => $id,
                ]);

                $remboursementAffiche = number_format($remboursement, 0, ',', ' ');
                $message = "Annulation acceptée. Remboursement : {$remboursementAffiche} Ar.";
                $type = 'succes';
            }
        }
    }

    $pdo = Database::connexion();
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => [],
        'dateJour' => $dateJour,
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::start();
