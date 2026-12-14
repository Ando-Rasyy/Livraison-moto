<?php
session_start();
require_once __DIR__ . '/../inc/fonction.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: saisie_tournee.php');
    exit;
}

$data = [
    'debut' => str_replace('T', ' ', trim($_POST['debut'] ?? '')),
    'fin' => str_replace('T', ' ', trim($_POST['fin'] ?? '')),
    'recette' => trim($_POST['recette'] ?? ''),
    'carburant' => trim($_POST['carburant'] ?? ''),
    'moto_id' => trim($_POST['moto_id'] ?? ''),
    'livreur_id' => trim($_POST['livreur_id'] ?? ''),
    'depot_id' => trim($_POST['depot_id'] ?? ''),
    'zone_id' => trim($_POST['zone_id'] ?? ''),
];

$_SESSION['tournee_data'] = $data;
$erreurs = validerTournee($data);

if (!$erreurs) {
    if (livreurChangeDeMoto($data['livreur_id'], $data['moto_id'], $data['debut'], $data['fin'])) {
        $erreurs[] = 'Ce livreur utilise déjà une autre moto pendant cet horaire.';
    }
}

if ($erreurs) {
    $_SESSION['tournee_erreurs'] = $erreurs;
} else {
    if (enregistrerTournee($data)) {
        unset($_SESSION['tournee_data']);
        $_SESSION['tournee_message'] = 'La tournée a été enregistrée.';
    } else {
        $_SESSION['tournee_erreurs'] = ['Erreur lors de l’enregistrement de la tournée.'];
    }
}

header('Location: saisie_tournee.php');
exit;
