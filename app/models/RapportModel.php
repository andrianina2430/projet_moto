<?php
namespace App\Models;

class RapportModel
{
    public static function listeJournaliere(?string $jour = null): array
    {
        $where  = $jour ? 'WHERE DATE(t.debut) = ?' : '';
        $params = $jour ? [$jour] : [];
        return Db::all(
            "SELECT DATE(t.debut) AS jour,
                    m.immatriculation AS moto,
                    CONCAT(l.nom, ' ', l.prenom) AS livreur,
                    SUM(t.km) AS kilometres_effectues,
                    SUM(t.recette) AS montant_recette,
                    SUM(t.carburant) AS montant_carburant
             FROM tournees t
             JOIN motos m    ON m.id = t.moto_id
             JOIN livreurs l ON l.id = t.livreur_id
             $where
             GROUP BY DATE(t.debut), m.id, m.immatriculation, l.id, l.nom, l.prenom
             ORDER BY jour, m.immatriculation",
            $params
        );
    }

    public static function beneficeParMoto(): array
    {
        return Db::all(
            'SELECT m.immatriculation AS moto,
                    COALESCE(SUM(t.recette), 0) AS total_recette,
                    COALESCE(SUM(t.carburant), 0) AS total_carburant,
                    COALESCE(SUM(t.recette - t.carburant), 0) AS total_benefice
             FROM motos m
             LEFT JOIN tournees t ON t.moto_id = m.id
             GROUP BY m.id, m.immatriculation
             ORDER BY total_benefice DESC'
        );
    }

    public static function beneficeParJour(): array
    {
        return Db::all(
            'SELECT DATE(debut) AS jour,
                    SUM(recette) AS total_recette,
                    SUM(carburant) AS total_carburant,
                    SUM(recette - carburant) AS total_benefice
             FROM tournees
             GROUP BY DATE(debut)
             ORDER BY jour'
        );
    }

    public static function tourneesRentables(): array
    {
        return Db::all(
            "SELECT DATE(t.debut) AS jour, t.id AS tournee,
                    m.immatriculation AS moto,
                    CONCAT(l.nom, ' ', l.prenom) AS livreur,
                    d.nom AS depot, z.nom AS zone,
                    t.recette, t.carburant,
                    (t.recette - t.carburant) AS benefice
             FROM tournees t
             JOIN motos m    ON m.id = t.moto_id
             JOIN livreurs l ON l.id = t.livreur_id
             JOIN depots d   ON d.id = t.depot_id
             JOIN zones z    ON z.id = t.zone_id
             JOIN (SELECT DATE(debut) AS jour, MAX(recette - carburant) AS max_benefice
                   FROM tournees GROUP BY DATE(debut)) mx
               ON mx.jour = DATE(t.debut) AND mx.max_benefice = (t.recette - t.carburant)
             ORDER BY jour, t.id"
        );
    }
}
