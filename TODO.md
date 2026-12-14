# TODO — TP Préparation Examen (Décembre 2026)

**Coopérative de livraison à moto, Antananarivo** — PHP Flight MVC, MySQL ou PostgreSQL

## Consignes de remplissage

- Ce fichier est à placer à la racine du dépôt Git du groupe, sous le nom `TODO.md`.
- Cocher chaque case terminée : `[ ]` devient `[x]`.
- Renseigner la colonne **Statut** : `À faire`, `En cours`, `Fait` ou `Bloqué`.
- Renseigner la colonne **Qui** avec le prénom de la personne responsable.
- Faire un commit à chaque étape cochée, puis pousser sur le dépôt (`git push`) afin de rendre l'avancement visible.
- Indiquer en dernière colonne le point bloquant éventuel ou une remarque courte.

## Identification du groupe

| Champ | Valeur |
|---|---|
| Étudiant 1 : nom, prénom | RAMANJATOMANITRA Ando Heritiana|
| Étudiant 1 : numéro étudiant | 4807|
| Étudiant 1 : user Git | Rasyymisk|
| Étudiant 2 : nom, prénom | RAKOTONDRAVAO Sitraka Adriano|
| Étudiant 2 : numéro étudiant | 4673|
| Étudiant 2 : user Git | sitrakaAdriano|
| SGBD choisi (MySQL ou PostgreSQL) | MySQL|
| Lien du dépôt Git | https://github.com/Ando-Rasyy/Livraison-moto.git |
| Date de dernière mise à jour | |

## Avancement global

| Partie | Progression (cases cochées / total) |
|---|---|
| 0. Préparation | 6 / 6 |
| 1. Conception de la base | 8 / 8 |
| 2. Jeu de données de test | 6 / 6 |
| 3. Saisie des tournées | 5 / 5 |
| 4. Requêtes : bénéfices et rentabilité | 7 / 7 |
| 5. Pannes et disponibilité | / 5 |
| 6. Salaire des livreurs | / 7 |
| 7. Application web (Flight MVC) | / 7 |
| 8. Finalisation | / 5 |

---

## 0. Préparation

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Dépôt Git créé et partagé avec l'enseignant | Ando| fait | |
| [x] | Projet Flight MVC installé (`composer install`) et page d'accueil affichée | Ando et Sitraka| fait | |
| [x] | Structure MVC en place (`controllers`, `models`, `views`, `config`) | Sitraka| fait | |
| [x] | Connexion à la base configurée et testée | Ando| fait | |
| [x] | Répartition des tâches entre les deux membres du binôme | Ando| fait | |
| [x] | Lecture complète du sujet et liste des questions au besoin | Sitraka| fait | |

## 1. Conception de la base de données

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Règles de gestion listées (livreur change de moto d'un jour à l'autre, jamais en cours de tournée) | Ando| Fait | Documentées dans `tp_prepa_exam/docs/regles_gestion.md` |
| [x] | Modèle conceptuel de données (MCD) dessiné | Ando| Fait | `tp_prepa_exam/docs/MCD.svg` |
| [x] | Modèle logique de données (MLD) rédigé | Ando| Fait | `tp_prepa_exam/docs/MLD.md` |
| [x] | Tables de référence : motos, livreurs, dépôts, zones de livraison | Ando| Fait | Définies dans `tp_prepa_exam/create_tables.sql` |
| [x] | Distance en km définie par couple (dépôt de départ, zone de livraison) | Ando| Fait | Table `distances_depot_zone` |
| [x] | Table des tournées : début, fin, recette, carburant, moto, livreur, dépôt, zone | Ando| Fait | Table `tournees` |
| [x] | Table des pannes de moto (date de début, date de fin) | Ando| Fait | Table `pannes` |
| [x] | Paramètres du salaire : versement minimum par moto, pourcentages 25 % et 8 % (historisés) | Ando| Fait | Table `parametres_salaire`, historisée par moto et date d'application |

Livrables de cette partie : schéma (image ou PDF) et script `create_tables.sql` dans le dépôt.

## 2. Jeu de données de test

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Script `insert_data.sql` créé | Ando| Fait | `tp_prepa_exam/insert_data.sql` |
| [x] | Au moins 4 motos et 4 livreurs | Ando| Fait | 4 motos et 4 livreurs insérés |
| [x] | Au moins 2 dépôts et 4 zones (ex : Analakely, Ivandry) avec distances | Ando| Fait | 2 dépôts, 4 zones et 8 couples dépôt–zone |
| [x] | Tournées réparties sur au moins 2 mois, avec plusieurs tournées par jour | Ando| Fait | Tournées de novembre et décembre 2026, plusieurs par date |
| [x] | Cas particuliers présents : un livreur sur deux motos à deux jours différents | Ando| Fait | Livreur 1 : moto 1 le 03/11, moto 2 le 04/11 |
| [x] | Pannes insérées, dont une qui chevauche deux mois | Ando| Fait | Moto 4 en panne du 28/11 au 03/12/2026 |

## 3. Saisie des tournées

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Formulaire de saisie : date et heure de début | Sitraka| fait | |
| [x] | Formulaire de saisie : date et heure de fin | Sitraka| fait | |
| [x] | Formulaire de saisie : montant de la recette (frais de livraison encaissés) | Sitraka| fait | |
| [x] | Formulaire de saisie : montant du carburant | Sitraka| fait | |
| [x] | Contrôle : un livreur ne change pas de moto en cours de tournée, et la fin est postérieure au début | Sitraka| fait | |

## 4. Requêtes : bénéfices et rentabilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | 1. Liste par jour des motos et du livreur correspondant | Ando| Fait | Affichée dans `pages/benefices.php` |
| [x] | 1.a Colonne « kilomètres effectués » | Ando| Fait | Fonction `getListeJournaliereTournees()` |
| [x] | 1.b Colonne « montant recette » | Ando| Fait | Fonction `getListeJournaliereTournees()` |
| [x] | 1.c Colonne « montant carburant » | Ando| Fait | Fonction `getListeJournaliereTournees()` |
| [x] | 2. Total du montant bénéfice par moto, avec bénéfice = recette − carburant | Ando| Fait | Fonction `getBeneficesParMoto()` |
| [x] | 3. Total du montant bénéfice par jour | Ando| Fait | Fonction `getBeneficesParJour()` |
| [x] | 4. Tournées les plus rentables par jour | Ando| Fait | Fonction `getTourneesPlusRentablesParJour()` |

Livrable : fichier `requetes.sql` contenant les requêtes numérotées comme dans le sujet.

## 5. Pannes et disponibilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Saisie d'une période de panne pour une moto | Sitraka|Fait | |
| [x] | 1. Motos disponibles à une date donnée (non en panne à cette date) |Sitraka| Fait| |
| [x] | 2. Taux de pannes par mois et par moto, en pourcentage (base : 25 jours de travail par mois)Sitraka| Fait | |
| [x] | Cas testé : panne à cheval sur deux mois |Sitraka| Fait | |
| [x] | Résultats vérifiés à la main sur un exemple |Sitraka| Fait | |

## 6. Salaire des livreurs

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Saisie du versement minimum par moto | | À faire | |
| [ ] | Versement du jour = total des recettes de la moto pour la journée | | À faire | |
| [ ] | Règle : 25 % du versement si versement ≥ minimum | | À faire | |
| [ ] | Règle : 8 % du versement si versement < minimum | | À faire | |
| [ ] | Pourcentages (25 % et 8 %) modifiables depuis l'application | | À faire | |
| [ ] | Affichage du salaire journalier de chaque livreur | | À faire | |
| [ ] | Vérification : après modification des pourcentages, les anciens salaires restent inchangés | | À faire | |

Indice de conception : conserver l'historique des paramètres avec une date d'application, ou enregistrer le pourcentage utilisé au moment du calcul.

## 7. Application web (Flight MVC)

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Routes définies et documentées | | À faire | |
| [ ] | Page liste journalière motos / livreurs (requête 1) | | À faire | |
| [ ] | Pages bénéfice par moto et bénéfice par jour (requêtes 2 et 3) | | À faire | |
| [ ] | Page des tournées les plus rentables par jour (requête 4) | | À faire | |
| [ ] | Pages pannes : saisie, motos disponibles, taux de pannes | | À faire | |
| [ ] | Page salaire journalier et page de paramétrage des pourcentages | | À faire | |
| [ ] | Navigation entre les pages (menu) | | À faire | |

## 8. Finalisation

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Application testée de bout en bout avec le jeu de données | | À faire | |
| [ ] | Dépôt propre : `create_tables.sql`, `insert_data.sql`, `requetes.sql`, schéma, `README.md` | | À faire | |
| [ ] | `README.md` : installation, identifiants de test, répartition du travail | | À faire | |
| [ ] | Dernier commit poussé avant l'heure limite | | À faire | |
| [ ] | Les deux membres du binôme sont capables d'expliquer toutes les requêtes | | À faire | |

---

## Journal de bord

| Date | Travail réalisé | Difficultés rencontrées | Prochaine étape |
|---|---|---|---|
| | | | |
| | | | |
| | | | |
