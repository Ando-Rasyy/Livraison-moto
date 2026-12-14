<?php
session_start();
require_once __DIR__ . '/../inc/fonction.php';

$livreurs = getLivreurs();
$motos = getMotos();
$depots = getDepots();
$zones = getZones();

$data = $_SESSION['tournee_data'] ?? [];
$erreurs = $_SESSION['tournee_erreurs'] ?? [];
$message = $_SESSION['tournee_message'] ?? '';

unset($_SESSION['tournee_data'], $_SESSION['tournee_erreurs'], $_SESSION['tournee_message']);

function ancienneValeur($data, $champ)
{
    $valeur = $data[$champ] ?? '';
    return escape(str_replace(' ', 'T', $valeur));
}

function estSelectionne($data, $champ, $valeur)
{
    return isset($data[$champ]) && (string) $data[$champ] === (string) $valeur;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Saisie d'une tournée</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<main class="container">
    <p><a href="../index.php">← Accueil</a></p>
    <h1>Saisie d'une tournée</h1>

    <?php if ($message) { ?>
        <div class="alert success"><?= escape($message) ?></div>
    <?php } ?>

    <?php if ($erreurs) { ?>
        <div class="alert error">
            <ul>
                <?php foreach ($erreurs as $erreur) { ?>
                    <li><?= escape($erreur) ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <form action="traitement_tournee.php" method="POST">
        <label>Livreur
            <select name="livreur_id" required>
                <option value="">Choisir un livreur</option>
                <?php foreach ($livreurs as $livreur) { ?>
                    <option value="<?= $livreur['livreur_id'] ?>" <?= estSelectionne($data, 'livreur_id', $livreur['livreur_id']) ? 'selected' : '' ?>><?= escape($livreur['nom_complet']) ?></option>
                <?php } ?>
            </select>
        </label>

        <label>Moto
            <select name="moto_id" required>
                <option value="">Choisir une moto</option>
                <?php foreach ($motos as $moto) { ?>
                    <option value="<?= $moto['moto_id'] ?>" <?= estSelectionne($data, 'moto_id', $moto['moto_id']) ? 'selected' : '' ?>><?= escape($moto['nom_complet']) ?></option>
                <?php } ?>
            </select>
        </label>

        <div class="grid">
            <label>Date et heure de début
                <input type="datetime-local" name="debut" value="<?= ancienneValeur($data, 'debut') ?>" required>
            </label>

            <label>Date et heure de fin
                <input type="datetime-local" name="fin" value="<?= ancienneValeur($data, 'fin') ?>" required>
            </label>
        </div>

        <div class="grid">
            <label>Recette
                <input type="number" name="recette" min="0" step="0.01" value="<?= ancienneValeur($data, 'recette') ?>" required>
            </label>

            <label>Carburant
                <input type="number" name="carburant" min="0" step="0.01" value="<?= ancienneValeur($data, 'carburant') ?>" required>
            </label>
        </div>

        <div class="grid">
            <label>Dépôt
                <select name="depot_id" required>
                    <option value="">Choisir un dépôt</option>
                    <?php foreach ($depots as $depot) { ?>
                        <option value="<?= $depot['depot_id'] ?>" <?= estSelectionne($data, 'depot_id', $depot['depot_id']) ? 'selected' : '' ?>><?= escape($depot['nom']) ?></option>
                    <?php } ?>
                </select>
            </label>

            <label>Zone
                <select name="zone_id" required>
                    <option value="">Choisir une zone</option>
                    <?php foreach ($zones as $zone) { ?>
                        <option value="<?= $zone['zone_id'] ?>" <?= estSelectionne($data, 'zone_id', $zone['zone_id']) ? 'selected' : '' ?>><?= escape($zone['nom']) ?></option>
                    <?php } ?>
                </select>
            </label>
        </div>

        <button type="submit">Enregistrer</button>
    </form>
</main>
</body>
</html>
