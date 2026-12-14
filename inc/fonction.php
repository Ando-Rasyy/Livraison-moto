<?php

require_once __DIR__ . '/connection.php';

function escape($texte)
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

function getLivreurs()
{
    $db = dbconnect();
    $resultat = mysqli_query($db, 'SELECT livreur_id, CONCAT(nom, " ", prenom) AS nom_complet FROM livreurs ORDER BY nom, prenom');
    return mysqli_fetch_all($resultat, MYSQLI_ASSOC);
}

function getMotos()
{
    $db = dbconnect();
    $resultat = mysqli_query($db, 'SELECT moto_id, CONCAT(immatriculation, " - ", modele) AS nom_complet FROM motos ORDER BY immatriculation');
    return mysqli_fetch_all($resultat, MYSQLI_ASSOC);
}

function getDepots()
{
    $db = dbconnect();
    $resultat = mysqli_query($db, 'SELECT depot_id, nom FROM depots ORDER BY nom');
    return mysqli_fetch_all($resultat, MYSQLI_ASSOC);
}

function getZones()
{
    $db = dbconnect();
    $resultat = mysqli_query($db, 'SELECT zone_id, nom FROM zones ORDER BY nom');
    return mysqli_fetch_all($resultat, MYSQLI_ASSOC);
}

function getListeJournaliereTournees()
{
    $db = dbconnect();
    $sql = 'SELECT
                DATE(t.debut) AS jour,
                m.immatriculation,
                CONCAT(l.prenom, " ", l.nom) AS livreur,
                SUM(d.distance_km) AS kilometres,
                SUM(t.recette) AS recette,
                SUM(t.carburant) AS carburant
            FROM tournees AS t
            INNER JOIN motos AS m ON m.moto_id = t.moto_id
            INNER JOIN livreurs AS l ON l.livreur_id = t.livreur_id
            INNER JOIN distances_depot_zone AS d
                ON d.depot_id = t.depot_id AND d.zone_id = t.zone_id
            GROUP BY DATE(t.debut), m.moto_id, m.immatriculation,
                     l.livreur_id, l.prenom, l.nom
            ORDER BY jour, m.immatriculation, livreur';
    $resultat = mysqli_query($db, $sql);
    return mysqli_fetch_all($resultat, MYSQLI_ASSOC);
}

function getBeneficesParMoto()
{
    $db = dbconnect();
    $sql = 'SELECT
                m.immatriculation,
                SUM(t.recette - t.carburant) AS benefice
            FROM tournees AS t
            INNER JOIN motos AS m ON m.moto_id = t.moto_id
            GROUP BY m.moto_id, m.immatriculation
            ORDER BY benefice DESC';
    $resultat = mysqli_query($db, $sql);
    return mysqli_fetch_all($resultat, MYSQLI_ASSOC);
}

function getBeneficesParJour()
{
    $db = dbconnect();
    $sql = 'SELECT
                DATE(debut) AS jour,
                SUM(recette - carburant) AS benefice
            FROM tournees
            GROUP BY DATE(debut)
            ORDER BY jour';
    $resultat = mysqli_query($db, $sql);
    return mysqli_fetch_all($resultat, MYSQLI_ASSOC);
}

function getTourneesPlusRentablesParJour()
{
    $db = dbconnect();
    $sql = 'SELECT
                t.tournee_id,
                DATE(t.debut) AS jour,
                m.immatriculation,
                CONCAT(l.prenom, " ", l.nom) AS livreur,
                t.recette,
                t.carburant,
                t.recette - t.carburant AS benefice
            FROM tournees AS t
            INNER JOIN motos AS m ON m.moto_id = t.moto_id
            INNER JOIN livreurs AS l ON l.livreur_id = t.livreur_id
            WHERE t.recette - t.carburant = (
                SELECT MAX(t2.recette - t2.carburant)
                FROM tournees AS t2
                WHERE DATE(t2.debut) = DATE(t.debut)
            )
            ORDER BY jour, t.tournee_id';
    $resultat = mysqli_query($db, $sql);
    return mysqli_fetch_all($resultat, MYSQLI_ASSOC);
}

function validerTournee($data)
{
    $erreurs = [];
    $champs = ['debut', 'fin', 'recette', 'carburant', 'moto_id', 'livreur_id', 'depot_id', 'zone_id'];

    foreach ($champs as $champ) {
        if (!isset($data[$champ]) || trim($data[$champ]) === '') {
            $erreurs[] = 'Tous les champs sont obligatoires.';
            break;
        }
    }

    $debut = strtotime($data['debut'] ?? '');
    $fin = strtotime($data['fin'] ?? '');

    if ($debut === false || $fin === false) {
        $erreurs[] = 'Les dates et heures sont invalides.';
    } elseif ($fin <= $debut) {
        $erreurs[] = 'La date de fin doit être postérieure à la date de début.';
    }

    $recette = str_replace(',', '.', $data['recette'] ?? '');
    $carburant = str_replace(',', '.', $data['carburant'] ?? '');

    if (!is_numeric($recette) || (float) $recette < 0) {
        $erreurs[] = 'La recette doit être positive ou égale à zéro.';
    }

    if (!is_numeric($carburant) || (float) $carburant < 0) {
        $erreurs[] = 'Le carburant doit être positif ou égal à zéro.';
    }

    return $erreurs;
}

function livreurChangeDeMoto($livreurId, $motoId, $debut, $fin)
{
    $db = dbconnect();
    $sql = 'SELECT moto_id FROM tournees
            WHERE livreur_id = ? AND debut < ? AND fin > ? LIMIT 1';

    $requete = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($requete, 'iss', $livreurId, $fin, $debut);
    mysqli_stmt_execute($requete);

    $resultat = mysqli_stmt_get_result($requete);
    $tournee = mysqli_fetch_assoc($resultat);

    return $tournee && (int) $tournee['moto_id'] !== (int) $motoId;
}

function enregistrerTournee($data)
{
    $db = dbconnect();
    $sql = 'INSERT INTO tournees
            (debut, fin, recette, carburant, moto_id, livreur_id, depot_id, zone_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)';

    $requete = mysqli_prepare($db, $sql);
    $recette = str_replace(',', '.', $data['recette']);
    $carburant = str_replace(',', '.', $data['carburant']);

    mysqli_stmt_bind_param(
        $requete,
        'ssddiiii',
        $data['debut'],
        $data['fin'],
        $recette,
        $carburant,
        $data['moto_id'],
        $data['livreur_id'],
        $data['depot_id'],
        $data['zone_id']
    );

    return mysqli_stmt_execute($requete);
}
