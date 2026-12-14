-- À exécuter une seule fois après create_tables.sql sur une base vide.
START TRANSACTION;

INSERT INTO livreurs (livreur_id, nom, prenom) VALUES
    (1, 'Rakoto', 'Andry'),
    (2, 'Rabe', 'Miora'),
    (3, 'Ranaivo', 'Hery'),
    (4, 'Rasoa', 'Lova');

INSERT INTO motos (moto_id, immatriculation, modele) VALUES
    (1, '1012 TAA', 'Honda CG 125'),
    (2, '2045 TAB', 'Yamaha YBR 125'),
    (3, '3087 TAC', 'Suzuki GN 125'),
    (4, '4120 TAD', 'TVS Apache 160');

INSERT INTO depots (depot_id, nom, adresse) VALUES
    (1, 'Depot Analakely', 'Analakely, Antananarivo'),
    (2, 'Depot Ivandry', 'Ivandry, Antananarivo');

INSERT INTO zones (zone_id, nom) VALUES
    (1, 'Analakely'),
    (2, 'Ivandry'),
    (3, 'Ankorondrano'),
    (4, 'Ambohijatovo');

-- Distances de tournée complètes (aller-retour), en kilomètres.
INSERT INTO distances_depot_zone (depot_id, zone_id, distance_km) VALUES
    (1, 1, 5.20),
    (1, 2, 14.00),
    (1, 3, 8.40),
    (1, 4, 6.80),
    (2, 1, 16.40),
    (2, 2, 7.60),
    (2, 3, 10.20),
    (2, 4, 11.60);

INSERT INTO parametres_salaire
    (moto_id, date_application, versement_minimum,
     taux_si_minimum_atteint, taux_si_minimum_non_atteint)
VALUES
    (1, '2026-01-01', 25000.00, 25.00, 8.00),
    (2, '2026-01-01', 30000.00, 25.00, 8.00),
    (2, '2026-12-01', 32000.00, 26.00, 9.00),
    (3, '2026-01-01', 28000.00, 25.00, 8.00),
    (4, '2026-01-01', 35000.00, 25.00, 8.00);

INSERT INTO tournees
    (tournee_id, debut, fin, recette, carburant,
     moto_id, livreur_id, depot_id, zone_id)
VALUES
    (1,  '2026-11-03 08:00:00', '2026-11-03 09:15:00', 12000.00, 2500.00, 1, 1, 1, 1),
    (2,  '2026-11-03 09:45:00', '2026-11-03 11:30:00', 18000.00, 3200.00, 1, 1, 1, 2),
    (3,  '2026-11-03 08:15:00', '2026-11-03 10:00:00', 14000.00, 2800.00, 2, 2, 2, 3),
    (4,  '2026-11-04 08:00:00', '2026-11-04 09:30:00', 22000.00, 3500.00, 2, 1, 1, 3),
    (5,  '2026-11-04 08:15:00', '2026-11-04 09:45:00', 16000.00, 3000.00, 3, 2, 2, 4),
    (6,  '2026-11-04 10:00:00', '2026-11-04 11:45:00', 19000.00, 3100.00, 1, 3, 1, 4),
    (7,  '2026-12-02 08:00:00', '2026-12-02 09:30:00', 21000.00, 3300.00, 3, 3, 1, 1),
    (8,  '2026-12-02 08:30:00', '2026-12-02 10:00:00', 17000.00, 2900.00, 2, 4, 2, 2),
    (9,  '2026-12-02 10:30:00', '2026-12-02 12:00:00', 26000.00, 3900.00, 1, 1, 1, 2),
    (10, '2026-12-03 08:00:00', '2026-12-03 09:30:00', 15000.00, 2700.00, 1, 1, 2, 4),
    (11, '2026-12-03 10:00:00', '2026-12-03 11:30:00', 23000.00, 3400.00, 3, 2, 2, 1),
    (12, '2026-12-03 08:15:00', '2026-12-03 09:45:00', 20000.00, 3200.00, 2, 3, 1, 3),
    (13, '2026-12-10 08:00:00', '2026-12-10 10:00:00', 28000.00, 4200.00, 4, 4, 1, 4),
    (14, '2026-12-10 10:30:00', '2026-12-10 12:00:00', 18000.00, 3100.00, 3, 1, 2, 3);

INSERT INTO pannes (panne_id, moto_id, date_debut, date_fin) VALUES
    (1, 4, '2026-11-28', '2026-12-03'),
    (2, 3, '2026-12-16', '2026-12-17');

COMMIT;
