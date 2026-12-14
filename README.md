# Livraison-moto

## Documentation

- [Règles de gestion](docs/regles_gestion.md)
- [MCD (SVG)](docs/MCD.svg)
- [MLD](docs/MLD.md)


## Base de données

Le schéma relationnel MySQL 8.0.16+ est défini dans [`create_tables.sql`](create_tables.sql).
Cette version minimale est requise pour appliquer les contraintes `CHECK` du schéma.
Le jeu d'essai est fourni dans [`insert_data.sql`](insert_data.sql) ; exécute-le après
le schéma sur une base vide.