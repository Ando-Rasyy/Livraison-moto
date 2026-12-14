<?php
session_start();

$resultats = $_SESSION['taux_pannes_resultats'] ?? [];
$mois = $_SESSION['taux_pannes_mois'] ?? date('Y-m');
unset($_SESSION['taux_pannes_resultats'], $_SESSION['taux_pannes_mois']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Taux de pannes</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<main class="container">
    <p><a href="../index.php">← Accueil</a></p>
    <h1>Taux de pannes par mois</h1>

    <form action="traitement_taux_pannes.php" method="POST">
        <label>Mois
            <input type="month" name="mois" value="<?= escape($mois) ?>" required>
        </label>
        <button type="submit">Calculer</button>
    </form>

    <?php if ($resultats) { ?>
        <h2>Résultat pour <?= escape($mois) ?></h2>
        <table>
            <thead>
                <tr>
                    <th>Moto</th>
                    <th>Modèle</th>
                    <th>Jours en panne</th>
                    <th>Taux</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($resultats as $moto) { ?>
                    <tr>
                        <td><?= escape($moto['immatriculation']) ?></td>
                        <td><?= escape($moto['modele']) ?></td>
                        <td><?= $moto['nombre_jours_panne'] ?></td>
                        <td><?= number_format($moto['taux_panne'], 2, ',', ' ') ?> %</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } ?>
</main>
</body>
</html>
