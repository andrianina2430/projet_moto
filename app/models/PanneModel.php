<?php
namespace App\Models;

class PanneModel
{
    public static function toutes(): array
    {
        return Db::all(
            'SELECT p.id, m.immatriculation AS moto, p.date_debut, p.date_fin,
                    DATEDIFF(p.date_fin, p.date_debut) + 1 AS jours
             FROM pannes p JOIN motos m ON m.id = p.moto_id
             ORDER BY p.date_debut DESC, p.id DESC'
        );
    }

    @return array
    public static function creer(array $in): array
    {
        $err = [];
        $moto = (int) ($in['moto_id'] ?? 0);
        $a = $in['date_debut'] ?? '';
        $b = $in['date_fin'] ?? '';
        $re = '/^\d{4}-\d{2}-\d{2}$/';
        if (!$moto) { $err[] = 'La moto est obligatoire.'; }
        if (!preg_match($re, $a) || !preg_match($re, $b)) {
            $err[] = 'Dates de début et de fin obligatoires.';
        } elseif ($b < $a) {
            $err[] = 'La date de fin doit être postérieure ou égale à la date de début.';
        }
        if ($err) {
            return [false, $err];
        }
        if ((int) Db::scalar(
            'SELECT COUNT(*) FROM pannes WHERE moto_id = ? AND date_debut <= ? AND date_fin >= ?',
            [$moto, $b, $a]
        ) > 0) {
            return [false, ['Cette moto a déjà une panne qui chevauche cette période.']];
        }
        Db::run('INSERT INTO pannes (moto_id, date_debut, date_fin) VALUES (?, ?, ?)', [$moto, $a, $b]);
        return [true, []];
    }
    public static function disponibles(string $date): array
    {
        return Db::all(
            'SELECT m.id, m.immatriculation, m.modele
             FROM motos m
             WHERE NOT EXISTS (
               SELECT 1 FROM pannes p
               WHERE p.moto_id = m.id AND ? BETWEEN p.date_debut AND p.date_fin
             )
             ORDER BY m.immatriculation',
            [$date]
        );
    }
    public static function tauxParMois(int $joursTravail = 25): array
    {
        $joursTravail = max(1, $joursTravail);
        return Db::all(
            "WITH RECURSIVE bornes AS (
               SELECT DATE_SUB(MIN(date_debut), INTERVAL DAYOFMONTH(MIN(date_debut)) - 1 DAY) AS dmin,
                      DATE_SUB(MAX(date_fin),   INTERVAL DAYOFMONTH(MAX(date_fin))   - 1 DAY) AS dmax
               FROM pannes
             ),
             mois AS (
               SELECT dmin AS premier_jour, dmax FROM bornes
               UNION ALL
               SELECT DATE_ADD(premier_jour, INTERVAL 1 MONTH), dmax
               FROM mois
               WHERE premier_jour < dmax
             )
             SELECT DATE_FORMAT(mo.premier_jour, '%Y-%m') AS mois,
                    m.immatriculation AS moto,
                    COALESCE(SUM(GREATEST(0,
                      DATEDIFF(LEAST(p.date_fin, LAST_DAY(mo.premier_jour)),
                               GREATEST(p.date_debut, mo.premier_jour)) + 1)), 0) AS jours_panne,
                    ROUND(100 * COALESCE(SUM(GREATEST(0,
                      DATEDIFF(LEAST(p.date_fin, LAST_DAY(mo.premier_jour)),
                               GREATEST(p.date_debut, mo.premier_jour)) + 1)), 0) / $joursTravail, 2) AS taux_panne_pct
             FROM mois mo
             CROSS JOIN motos m
             LEFT JOIN pannes p
                    ON p.moto_id = m.id
                   AND p.date_debut <= LAST_DAY(mo.premier_jour)
                   AND p.date_fin   >= mo.premier_jour
             GROUP BY mo.premier_jour, m.id, m.immatriculation
             ORDER BY mo.premier_jour, m.immatriculation"
        );
    }
}