-- ============================================================
-- requetes.sql — numérotation identique au sujet (MySQL 8.0+)
-- ============================================================
USE livraison_moto;

-- ------------------------------------------------------------
-- PARTIE 1 — Bénéfices et rentabilité
-- ------------------------------------------------------------

-- 1 + 1.a + 1.b + 1.c : liste par jour des motos et du livreur,
--     avec kilomètres effectués, montant recette, montant carburant
SELECT DATE(t.debut)                  AS jour,
       m.immatriculation              AS moto,
       CONCAT(l.nom, ' ', l.prenom)   AS livreur,
       SUM(t.km)                      AS kilometres_effectues,   -- 1.a
       SUM(t.recette)                 AS montant_recette,        -- 1.b
       SUM(t.carburant)               AS montant_carburant       -- 1.c
FROM tournees t
JOIN motos    m ON m.id = t.moto_id
JOIN livreurs l ON l.id = t.livreur_id
GROUP BY DATE(t.debut), m.id, m.immatriculation, l.id, l.nom, l.prenom
ORDER BY jour, m.immatriculation;

-- 2 : total du montant bénéfice par moto (bénéfice = recette - carburant)
SELECT m.immatriculation              AS moto,
       SUM(t.recette)                 AS total_recette,
       SUM(t.carburant)               AS total_carburant,
       SUM(t.recette - t.carburant)   AS total_benefice
FROM motos m
LEFT JOIN tournees t ON t.moto_id = m.id
GROUP BY m.id, m.immatriculation
ORDER BY total_benefice DESC;

-- 3 : total du montant bénéfice par jour
SELECT DATE(debut)                    AS jour,
       SUM(recette)                   AS total_recette,
       SUM(carburant)                 AS total_carburant,
       SUM(recette - carburant)       AS total_benefice
FROM tournees
GROUP BY DATE(debut)
ORDER BY jour;

-- 4 : tournées les plus rentables par jour (ex æquo conservés)
SELECT DATE(t.debut)                  AS jour,
       t.id                           AS tournee,
       m.immatriculation              AS moto,
       CONCAT(l.nom, ' ', l.prenom)   AS livreur,
       d.nom                          AS depot,
       z.nom                          AS zone,
       t.recette, t.carburant,
       (t.recette - t.carburant)      AS benefice
FROM tournees t
JOIN motos    m ON m.id = t.moto_id
JOIN livreurs l ON l.id = t.livreur_id
JOIN depots   d ON d.id = t.depot_id
JOIN zones    z ON z.id = t.zone_id
JOIN (SELECT DATE(debut) AS jour, MAX(recette - carburant) AS max_benefice
      FROM tournees GROUP BY DATE(debut)) mx
  ON mx.jour = DATE(t.debut) AND mx.max_benefice = (t.recette - t.carburant)
ORDER BY jour, t.id;

-- ------------------------------------------------------------
-- PARTIE 2 — Pannes et disponibilité
-- ------------------------------------------------------------

-- Saisie d'une période de panne
-- INSERT INTO pannes (moto_id, date_debut, date_fin) VALUES (2, '2026-10-28', '2026-11-03');

-- 1 : motos disponibles à une date donnée (ici 2026-10-30)
SELECT m.id, m.immatriculation, m.modele
FROM motos m
WHERE NOT EXISTS (
  SELECT 1 FROM pannes p
  WHERE p.moto_id = m.id
    AND '2026-10-30' BETWEEN p.date_debut AND p.date_fin
)
ORDER BY m.immatriculation;

-- 2 : taux de pannes par mois et par moto, en % (base : 25 jours de travail / mois)
--     Une panne à cheval sur deux mois est découpée : on compte les jours
--     de chevauchement entre la panne et chaque mois.
WITH RECURSIVE bornes AS (
  SELECT DATE_SUB(MIN(date_debut), INTERVAL DAYOFMONTH(MIN(date_debut)) - 1 DAY) AS dmin,
         DATE_SUB(MAX(date_fin),   INTERVAL DAYOFMONTH(MAX(date_fin))   - 1 DAY) AS dmax
  FROM pannes
),
mois AS (
  SELECT dmin AS premier_jour FROM bornes
  UNION ALL
  SELECT DATE_ADD(mois.premier_jour, INTERVAL 1 MONTH)
  FROM mois JOIN bornes ON mois.premier_jour < bornes.dmax
)
SELECT DATE_FORMAT(mo.premier_jour, '%Y-%m') AS mois,
       m.immatriculation                     AS moto,
       COALESCE(SUM(GREATEST(0,
         DATEDIFF(LEAST(p.date_fin, LAST_DAY(mo.premier_jour)),
                  GREATEST(p.date_debut, mo.premier_jour)) + 1)), 0) AS jours_panne,
       ROUND(100 * COALESCE(SUM(GREATEST(0,
         DATEDIFF(LEAST(p.date_fin, LAST_DAY(mo.premier_jour)),
                  GREATEST(p.date_debut, mo.premier_jour)) + 1)), 0) / 25, 2) AS taux_panne_pct
FROM mois mo
CROSS JOIN motos m
LEFT JOIN pannes p
       ON p.moto_id = m.id
      AND p.date_debut <= LAST_DAY(mo.premier_jour)
      AND p.date_fin   >= mo.premier_jour
GROUP BY mo.premier_jour, m.id, m.immatriculation
ORDER BY mo.premier_jour, m.immatriculation;

-- ------------------------------------------------------------
-- PARTIE 3 — Salaire des livreurs
-- ------------------------------------------------------------

-- Saisie du versement minimum d'une moto (nouvelle ligne = historique conservé)
-- INSERT INTO versements_minimum (moto_id, montant, date_application) VALUES (1, 130000, CURDATE());

-- Modification des pourcentages (nouvelle ligne = anciens salaires inchangés)
-- INSERT INTO parametres_salaire (date_application, taux_haut, taux_bas) VALUES (CURDATE(), 30, 10);

-- 1 : salaire journalier de chaque livreur
--     versement du jour = total des recettes de la moto pour la journée
--     salaire = versement * taux_haut si versement >= minimum, sinon * taux_bas
--     minimum et taux = dernière valeur dont date_application <= jour
SELECT v.jour,
       m.immatriculation                AS moto,
       CONCAT(l.nom, ' ', l.prenom)     AS livreur,
       v.versement,
       vm.montant                       AS versement_minimum,
       IF(v.versement >= vm.montant, ps.taux_haut, ps.taux_bas) AS taux_pct,
       ROUND(v.versement * IF(v.versement >= vm.montant, ps.taux_haut, ps.taux_bas) / 100, 2) AS salaire
FROM (SELECT DATE(debut) AS jour, moto_id, livreur_id, SUM(recette) AS versement
      FROM tournees
      GROUP BY DATE(debut), moto_id, livreur_id) v
JOIN motos    m ON m.id = v.moto_id
JOIN livreurs l ON l.id = v.livreur_id
JOIN versements_minimum vm ON vm.id = (
       SELECT x.id FROM versements_minimum x
       WHERE x.moto_id = v.moto_id AND x.date_application <= v.jour
       ORDER BY x.date_application DESC, x.id DESC LIMIT 1)
JOIN parametres_salaire ps ON ps.id = (
       SELECT y.id FROM parametres_salaire y
       WHERE y.date_application <= v.jour
       ORDER BY y.date_application DESC, y.id DESC LIMIT 1)
ORDER BY v.jour, l.nom;
