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

function validerPanne($data)
{
    $erreurs = [];

    if (!isset($data['moto_id']) || trim($data['moto_id']) === '') {
        $erreurs[] = 'Veuillez choisir une moto.';
    }

    if (!isset($data['date_debut']) || !isset($data['date_fin']) ||
        trim($data['date_debut']) === '' || trim($data['date_fin']) === '') {
        $erreurs[] = 'Les dates de début et de fin sont obligatoires.';
    } elseif (strtotime($data['date_fin']) < strtotime($data['date_debut'])) {
        $erreurs[] = 'La date de fin doit être égale ou postérieure à la date de début.';
    }

    return $erreurs;
}

function enregistrerPanne($data)
{
    $db = dbconnect();
    $sql = 'INSERT INTO pannes (moto_id, date_debut, date_fin) VALUES (?, ?, ?)';

    $requete = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param(
        $requete,
        'iss',
        $data['moto_id'],
        $data['date_debut'],
        $data['date_fin']
    );

    return mysqli_stmt_execute($requete);
}

function getMotosDisponibles($date)
{
    $db = dbconnect();

    $sql = 'SELECT m.moto_id, m.immatriculation, m.modele
            FROM motos m
            WHERE NOT EXISTS (
                SELECT 1
                FROM pannes p
                WHERE p.moto_id = m.moto_id
                  AND p.date_debut <= ?
                  AND p.date_fin >= ?
            )
            ORDER BY m.immatriculation';

    $requete = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($requete, 'ss', $date, $date);
    mysqli_stmt_execute($requete);

    $resultat = mysqli_stmt_get_result($requete);
    return mysqli_fetch_all($resultat, MYSQLI_ASSOC);
}

function getTauxPannesParMois($mois)
{
    $db = dbconnect();

    $annee = (int) substr($mois, 0, 4);
    $numeroMois = (int) substr($mois, 5, 2);

    $premierJour = sprintf('%04d-%02d-01', $annee, $numeroMois);
    $dernierJour = date('Y-m-t', strtotime($premierJour));

    $resultat = mysqli_query($db, 'SELECT moto_id, immatriculation, modele FROM motos ORDER BY immatriculation');
    $motos = mysqli_fetch_all($resultat, MYSQLI_ASSOC);
    $tableau = [];

    foreach ($motos as $moto) {
        $nombreJours = 0;

        $jour = $premierJour;
        while ($jour <= $dernierJour) {
            $sql = 'SELECT panne_id
                    FROM pannes
                    WHERE moto_id = ?
                      AND date_debut <= ?
                      AND date_fin >= ?
                    LIMIT 1';

            $requete = mysqli_prepare($db, $sql);
            mysqli_stmt_bind_param($requete, 'iss', $moto['moto_id'], $jour, $jour);
            mysqli_stmt_execute($requete);

            $resultatJour = mysqli_stmt_get_result($requete);
            if (mysqli_fetch_assoc($resultatJour)) {
                $nombreJours++;
            }

            $jour = date('Y-m-d', strtotime($jour . ' +1 day'));
        }

        $moto['nombre_jours_panne'] = $nombreJours;
        $moto['taux_panne'] = round(($nombreJours / 25) * 100, 2);
        $tableau[] = $moto;
    }

    return $tableau;
}
