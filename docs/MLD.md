# Modèle logique de données (MLD)

Le schéma cible le SGBD choisi dans le suivi du TP : MySQL avec InnoDB. Les
identifiants sont des clés primaires techniques auto-incrémentées, sauf pour
les paramètres de salaire et les distances, dont la clé est composée.

## Relations

- **LIVREURS** (`livreur_id` PK, nom, prenom)
- **MOTOS** (`moto_id` PK, immatriculation UQ, modele)
- **DEPOTS** (`depot_id` PK, nom UQ, adresse)
- **ZONES** (`zone_id` PK, nom UQ)
- **DISTANCES_DEPOT_ZONE** (`depot_id` PK, FK → DEPOTS, `zone_id` PK, FK → ZONES, distance_km)
- **TOURNEES** (`tournee_id` PK, debut, fin, recette, carburant, `moto_id` FK → MOTOS, `livreur_id` FK → LIVREURS, (`depot_id`, `zone_id`) FK → DISTANCES_DEPOT_ZONE)
- **PANNES** (`panne_id` PK, `moto_id` FK → MOTOS, date_debut, date_fin)
- **PARAMETRES_SALAIRE** (`moto_id` PK/FK → MOTOS, `date_application` PK, versement_minimum, taux_si_minimum_atteint, taux_si_minimum_non_atteint)

`UQ` désigne une contrainte d'unicité. Les noms et les types SQL complets,
ainsi que les contraintes de validation, figurent dans [`../create_tables.sql`](../create_tables.sql).

## Relations et cardinalités

- Un livreur peut effectuer zéro à plusieurs tournées ; chaque tournée a exactement un livreur.
- Une moto peut être utilisée pour zéro à plusieurs tournées et avoir zéro à plusieurs pannes ; chaque tournée et chaque panne concernent exactement une moto.
- Un dépôt et une zone peuvent participer à plusieurs couples de distance. Chaque couple dépôt–zone ne possède qu'une distance de tournée.
- Chaque tournée utilise un seul couple dépôt–zone existant. La distance correspond au trajet complet, aller-retour.
- Une moto peut avoir plusieurs versions de ses paramètres de salaire, chacune prenant effet à une date donnée. Le calcul d'un salaire utilise la version applicable à la date concernée.

La moto et le livreur étant enregistrés sur chaque tournée, la moto peut changer
d'une tournée à l'autre, sans pouvoir changer au milieu d'une tournée.
