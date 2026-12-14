<?php
session_start();
require_once __DIR__ . '/../inc/fonction.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: taux_pannes.php');
    exit;
}

$mois = trim($_POST['mois'] ?? '');

if (!preg_match('/^\d{4}-\d{2}$/', $mois)) {
    $_SESSION['taux_pannes_resultats'] = [];
    $_SESSION['taux_pannes_mois'] = date('Y-m');
} else {
    $_SESSION['taux_pannes_resultats'] = getTauxPannesParMois($mois);
    $_SESSION['taux_pannes_mois'] = $mois;
}

header('Location: taux_pannes.php');
exit;
