-- ============================================================
-- TP Préparation Examen (déc. 2026) — Coopérative de livraison à moto
-- MySQL 8.0+ (requis : CHECK, WITH RECURSIVE)
-- ============================================================
CREATE DATABASE IF NOT EXISTS livraison_moto
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE livraison_moto;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS tournees;
DROP TABLE IF EXISTS pannes;
DROP TABLE IF EXISTS versements_minimum;
DROP TABLE IF EXISTS parametres_salaire;
DROP TABLE IF EXISTS distances;
DROP TABLE IF EXISTS zones;
DROP TABLE IF EXISTS depots;
DROP TABLE IF EXISTS livreurs;
DROP TABLE IF EXISTS motos;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------- Tables de référence ----------
CREATE TABLE motos (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  immatriculation VARCHAR(20)  NOT NULL UNIQUE,
  modele          VARCHAR(60)  NULL
) ENGINE=InnoDB;

CREATE TABLE livreurs (
  id     INT AUTO_INCREMENT PRIMARY KEY,
  nom    VARCHAR(60) NOT NULL,
  prenom VARCHAR(60) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE depots (
  id  INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE zones (
  id  INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Distance (km) d'une tournée, connue à l'avance : couple (dépôt de départ, zone)
CREATE TABLE distances (
  depot_id INT          NOT NULL,
  zone_id  INT          NOT NULL,
  km       DECIMAL(6,2) NOT NULL CHECK (km > 0),
  PRIMARY KEY (depot_id, zone_id),
  FOREIGN KEY (depot_id) REFERENCES depots(id),
  FOREIGN KEY (zone_id)  REFERENCES zones(id)
) ENGINE=InnoDB;

-- ---------- Tournées ----------
-- Une tournée = ALLER (dépôt -> zone) puis RETOUR (zone -> dépôt).
-- km = distance de la tournée complète, recopiée depuis `distances` à la saisie.
CREATE TABLE tournees (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  moto_id     INT           NOT NULL,
  livreur_id  INT           NOT NULL,
  depot_id    INT           NOT NULL,
  zone_id     INT           NOT NULL,
  debut       DATETIME      NOT NULL,
  fin         DATETIME      NOT NULL,
  recette     DECIMAL(12,2) NOT NULL CHECK (recette >= 0),
  carburant   DECIMAL(12,2) NOT NULL CHECK (carburant >= 0),
  km          DECIMAL(6,2)  NOT NULL,
  CONSTRAINT ck_tournee_dates CHECK (fin > debut),
  FOREIGN KEY (moto_id)    REFERENCES motos(id),
  FOREIGN KEY (livreur_id) REFERENCES livreurs(id),
  FOREIGN KEY (depot_id, zone_id) REFERENCES distances(depot_id, zone_id),
  INDEX idx_tournees_debut (debut),
  INDEX idx_tournees_moto (moto_id, debut),
  INDEX idx_tournees_livreur (livreur_id, debut)
) ENGINE=InnoDB;

-- ---------- Pannes ----------
CREATE TABLE pannes (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  moto_id    INT  NOT NULL,
  date_debut DATE NOT NULL,
  date_fin   DATE NOT NULL,
  CONSTRAINT ck_panne_dates CHECK (date_fin >= date_debut),
  FOREIGN KEY (moto_id) REFERENCES motos(id),
  INDEX idx_pannes_moto (moto_id, date_debut, date_fin)
) ENGINE=InnoDB;

-- ---------- Paramètres du salaire (historisés) ----------
-- Une ligne = valeurs applicables à partir de date_application.
-- Pour un jour J on utilise la ligne la plus récente dont date_application <= J :
-- modifier un paramètre = INSERT d'une nouvelle ligne, jamais UPDATE
-- => les anciens salaires restent inchangés.
CREATE TABLE parametres_salaire (
  id               INT AUTO_INCREMENT PRIMARY KEY,
  date_application DATE         NOT NULL,
  taux_haut        DECIMAL(5,2) NOT NULL,   -- 25 % si versement >= minimum
  taux_bas         DECIMAL(5,2) NOT NULL,   -- 8 %  si versement <  minimum
  INDEX idx_param_date (date_application)
) ENGINE=InnoDB;

-- Versement minimum par moto (historisé de la même façon)
CREATE TABLE versements_minimum (
  id               INT AUTO_INCREMENT PRIMARY KEY,
  moto_id          INT           NOT NULL,
  montant          DECIMAL(12,2) NOT NULL CHECK (montant >= 0),
  date_application DATE          NOT NULL,
  FOREIGN KEY (moto_id) REFERENCES motos(id),
  INDEX idx_vm (moto_id, date_application)
) ENGINE=InnoDB;
