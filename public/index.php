<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/ControllerReservation.php';
use App\ControllerReservation;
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
        $requete = $pdo->prepare(
            "INSERT INTO reservations
                (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
            VALUES
                (:client, :menu, :couverts, :date_debut, :date_fin, 0, 'confirmee', :date_jour)"
        );
        $requete->execute([
            'client' => $client,
            'menu' => $menu,
            'couverts' => (int) $couverts,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin,
            'date_jour' => $date_jour,
        ]);

        $message = 'Réservation enregistrée avec succès.';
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

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::start();
