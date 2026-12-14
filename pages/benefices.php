<?php
require_once __DIR__ . '/../inc/fonction.php';

$tourneesParJour = getListeJournaliereTournees();
$beneficesParMoto = getBeneficesParMoto();
$beneficesParJour = getBeneficesParJour();
$tourneesRentables = getTourneesPlusRentablesParJour();

function afficherMontant($montant)
{
    return number_format((float) $montant, 2, ',', ' ') . ' Ar';
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bénéfices et rentabilité</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<main class="container">
    <p><a href="../index.php">← Accueil</a></p>
    <h1>Bénéfices et rentabilité</h1>

    <h2>1. Liste par jour</h2>
    <?php if ($tourneesParJour) { ?>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Jour</th>
                        <th>Moto</th>
                        <th>Livreur</th>
                        <th>Distance (km)</th>
                        <th>Recette</th>
                        <th>Carburant</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tourneesParJour as $ligne) { ?>
                        <tr>
                            <td><?= escape($ligne['jour']) ?></td>
                            <td><?= escape($ligne['immatriculation']) ?></td>
                            <td><?= escape($ligne['livreur']) ?></td>
                            <td><?= escape($ligne['kilometres']) ?></td>
                            <td><?= escape(afficherMontant($ligne['recette'])) ?></td>
                            <td><?= escape(afficherMontant($ligne['carburant'])) ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } else { ?>
        <p>Aucune tournée enregistrée.</p>
    <?php } ?>

    <h2>2. Bénéfice total par moto</h2>
    <?php if ($beneficesParMoto) { ?>
        <div class="table-scroll">
            <table>
                <thead><tr><th>Moto</th><th>Bénéfice</th></tr></thead>
                <tbody>
                    <?php foreach ($beneficesParMoto as $ligne) { ?>
                        <tr>
                            <td><?= escape($ligne['immatriculation']) ?></td>
                            <td><?= escape(afficherMontant($ligne['benefice'])) ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } else { ?>
        <p>Aucune tournée enregistrée.</p>
    <?php } ?>

    <h2>3. Bénéfice total par jour</h2>
    <?php if ($beneficesParJour) { ?>
        <div class="table-scroll">
            <table>
                <thead><tr><th>Jour</th><th>Bénéfice</th></tr></thead>
                <tbody>
                    <?php foreach ($beneficesParJour as $ligne) { ?>
                        <tr>
                            <td><?= escape($ligne['jour']) ?></td>
                            <td><?= escape(afficherMontant($ligne['benefice'])) ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } else { ?>
        <p>Aucune tournée enregistrée.</p>
    <?php } ?>

    <h2>4. Tournées les plus rentables par jour</h2>
    <?php if ($tourneesRentables) { ?>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Jour</th>
                        <th>Moto</th>
                        <th>Livreur</th>
                        <th>Recette</th>
                        <th>Carburant</th>
                        <th>Bénéfice</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tourneesRentables as $ligne) { ?>
                        <tr>
                            <td><?= escape($ligne['jour']) ?></td>
                            <td><?= escape($ligne['immatriculation']) ?></td>
                            <td><?= escape($ligne['livreur']) ?></td>
                            <td><?= escape(afficherMontant($ligne['recette'])) ?></td>
                            <td><?= escape(afficherMontant($ligne['carburant'])) ?></td>
                            <td><?= escape(afficherMontant($ligne['benefice'])) ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } else { ?>
        <p>Aucune tournée enregistrée.</p>
    <?php } ?>
</main>
</body>
</html>
