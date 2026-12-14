<?php
session_start();
require_once __DIR__ . '/../inc/fonction.php';

$motos = getMotos();
$data = $_SESSION['panne_data'] ?? [];
$erreurs = $_SESSION['panne_erreurs'] ?? [];
$message = $_SESSION['panne_message'] ?? '';

unset($_SESSION['panne_data'], $_SESSION['panne_erreurs'], $_SESSION['panne_message']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Saisie d'une panne</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<main class="container">
    <p><a href="../index.php">← Accueil</a></p>
    <h1>Saisie d'une panne</h1>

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

    <form action="traitement_panne.php" method="POST">
        <label>Moto
            <select name="moto_id" required>
                <option value="">Choisir une moto</option>
                <?php foreach ($motos as $moto) { ?>
                    <option value="<?= $moto['moto_id'] ?>" <?= isset($data['moto_id']) && $data['moto_id'] == $moto['moto_id'] ? 'selected' : '' ?>><?= escape($moto['nom_complet']) ?></option>
                <?php } ?>
            </select>
        </label>

        <div class="grid">
            <label>Date de début
                <input type="date" name="date_debut" value="<?= escape($data['date_debut'] ?? '') ?>" required>
            </label>

            <label>Date de fin
                <input type="date" name="date_fin" value="<?= escape($data['date_fin'] ?? '') ?>" required>
            </label>
        </div>

        <button type="submit">Enregistrer la panne</button>
    </form>
</main>
</body>
</html>
