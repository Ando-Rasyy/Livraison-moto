<?php
session_start();
require_once __DIR__ . '/../inc/fonction.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: saisie_panne.php');
    exit;
}

$data = [
    'moto_id' => trim($_POST['moto_id'] ?? ''),
    'date_debut' => trim($_POST['date_debut'] ?? ''),
    'date_fin' => trim($_POST['date_fin'] ?? '')
];

$_SESSION['panne_data'] = $data;
$erreurs = validerPanne($data);

if ($erreurs) {
    $_SESSION['panne_erreurs'] = $erreurs;
} else {
    if (enregistrerPanne($data)) {
        unset($_SESSION['panne_data']);
        $_SESSION['panne_message'] = 'La période de panne a été enregistrée.';
    } else {
        $_SESSION['panne_erreurs'] = ['Erreur lors de l’enregistrement de la panne.'];
    }
}

header('Location: saisie_panne.php');
exit;
