CREATE TABLE livreurs (
    livreur_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE motos (
    moto_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(20) NOT NULL UNIQUE,
    modele VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE depots (
    depot_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    adresse VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE zones (
    zone_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE distances_depot_zone (
    depot_id INT UNSIGNED NOT NULL,
    zone_id INT UNSIGNED NOT NULL,
    distance_km DECIMAL(8, 2) NOT NULL,
    PRIMARY KEY (depot_id, zone_id),
    CONSTRAINT chk_distance_positive CHECK (distance_km > 0),
    CONSTRAINT fk_distance_depot
        FOREIGN KEY (depot_id) REFERENCES depots (depot_id),
    CONSTRAINT fk_distance_zone
        FOREIGN KEY (zone_id) REFERENCES zones (zone_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tournees (
    tournee_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    debut DATETIME NOT NULL,
    fin DATETIME NOT NULL,
    recette DECIMAL(12, 2) NOT NULL,
    carburant DECIMAL(12, 2) NOT NULL,
    moto_id INT UNSIGNED NOT NULL,
    livreur_id INT UNSIGNED NOT NULL,
    depot_id INT UNSIGNED NOT NULL,
    zone_id INT UNSIGNED NOT NULL,
    CONSTRAINT chk_tournee_dates CHECK (fin > debut),
    CONSTRAINT chk_tournee_recette CHECK (recette >= 0),
    CONSTRAINT chk_tournee_carburant CHECK (carburant >= 0),
    CONSTRAINT fk_tournee_moto
        FOREIGN KEY (moto_id) REFERENCES motos (moto_id),
    CONSTRAINT fk_tournee_livreur
        FOREIGN KEY (livreur_id) REFERENCES livreurs (livreur_id),
    CONSTRAINT fk_tournee_distance
        FOREIGN KEY (depot_id, zone_id)
        REFERENCES distances_depot_zone (depot_id, zone_id),
    INDEX idx_tournees_debut (debut),
    INDEX idx_tournees_moto_debut (moto_id, debut),
    INDEX idx_tournees_livreur_debut (livreur_id, debut)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pannes (
    panne_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    moto_id INT UNSIGNED NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    CONSTRAINT chk_panne_dates CHECK (date_fin >= date_debut),
    CONSTRAINT fk_panne_moto
        FOREIGN KEY (moto_id) REFERENCES motos (moto_id),
    INDEX idx_pannes_moto_dates (moto_id, date_debut, date_fin)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE parametres_salaire (
    moto_id INT UNSIGNED NOT NULL,
    date_application DATE NOT NULL,
    versement_minimum DECIMAL(12, 2) NOT NULL,
    taux_si_minimum_atteint DECIMAL(5, 2) NOT NULL DEFAULT 25.00,
    taux_si_minimum_non_atteint DECIMAL(5, 2) NOT NULL DEFAULT 8.00,
    PRIMARY KEY (moto_id, date_application),
    CONSTRAINT chk_salaire_minimum CHECK (versement_minimum >= 0),
    CONSTRAINT chk_salaire_taux_atteint
        CHECK (taux_si_minimum_atteint BETWEEN 0 AND 100),
    CONSTRAINT chk_salaire_taux_non_atteint
        CHECK (taux_si_minimum_non_atteint BETWEEN 0 AND 100),
    CONSTRAINT fk_parametres_salaire_moto
        FOREIGN KEY (moto_id) REFERENCES motos (moto_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
