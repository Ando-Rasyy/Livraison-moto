<?php
session_start();
require_once __DIR__ . '/../inc/fonction.php';

$date = $_GET['date'] ?? '';
$motos = [];

if ($date !== '') {
    $timestamp = strtotime($date);
    if ($timestamp !== false) {
        $motos = getMotosDisponibles($date);
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Motos disponibles</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<main class="container">
    <p><a href="../index.php">← Accueil</a></p>
    <h1>Motos disponibles à une date</h1>

    <form action="motos_disponibles.php" method="GET">
        <label>Date
            <input type="date" name="date" value="<?= escape($date) ?>" required>
        </label>
        <button type="submit">Afficher</button>
    </form>

    <?php if ($date !== '') { ?>
        <h2>Résultat du <?= escape(date('d/m/Y', strtotime($date))) ?></h2>

        <?php if ($motos) { ?>
            <table>
                <thead>
                    <tr><th>Immatriculation</th><th>Modèle</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($motos as $moto) { ?>
                        <tr>
                            <td><?= escape($moto['immatriculation']) ?></td>
                            <td><?= escape($moto['modele']) ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <p>Aucune moto disponible pour cette date.</p>
        <?php } ?>
    <?php } ?>
</main>
</body>
</html>
