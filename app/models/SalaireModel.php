<?php
namespace App\Models;

class SalaireModel
{

    public static function journalier(?string $jour = null): array
    {
        $where  = $jour ? 'WHERE DATE(debut) = ?' : '';
        $params = $jour ? [$jour] : [];
        return Db::all(
            "SELECT v.jour,
                    m.immatriculation AS moto,
                    CONCAT(l.nom, ' ', l.prenom) AS livreur,
                    v.versement,
                    vm.montant AS versement_minimum,
                    IF(v.versement >= vm.montant, ps.taux_haut, ps.taux_bas) AS taux_pct,
                    ROUND(v.versement * IF(v.versement >= vm.montant, ps.taux_haut, ps.taux_bas) / 100, 2) AS salaire
             FROM (SELECT DATE(debut) AS jour, moto_id, livreur_id, SUM(recette) AS versement
                   FROM tournees
                   $where
                   GROUP BY DATE(debut), moto_id, livreur_id) v
             JOIN motos m    ON m.id = v.moto_id
             JOIN livreurs l ON l.id = v.livreur_id
             JOIN versements_minimum vm ON vm.id = (
                    SELECT x.id FROM versements_minimum x
                    WHERE x.moto_id = v.moto_id AND x.date_application <= v.jour
                    ORDER BY x.date_application DESC, x.id DESC LIMIT 1)
             JOIN parametres_salaire ps ON ps.id = (
                    SELECT y.id FROM parametres_salaire y
                    WHERE y.date_application <= v.jour
                    ORDER BY y.date_application DESC, y.id DESC LIMIT 1)
             ORDER BY v.jour, l.nom",
            $params
        );
    }

    public static function historiqueTaux(): array
    {
        return Db::all('SELECT date_application, taux_haut, taux_bas FROM parametres_salaire ORDER BY date_application DESC, id DESC');
    }

    public static function historiqueVersements(): array
    {
        return Db::all(
            'SELECT m.immatriculation AS moto, vm.montant, vm.date_application
             FROM versements_minimum vm JOIN motos m ON m.id = vm.moto_id
             ORDER BY vm.date_application DESC, vm.id DESC, m.immatriculation'
        );
    }

    public static function ajouterTaux(array $in): array
    {
        $haut = $in['taux_haut'] ?? '';
        $bas  = $in['taux_bas'] ?? '';
        $date = $in['date_application'] ?? '';
        $err = [];
        foreach (['taux_haut' => $haut, 'taux_bas' => $bas] as $k => $v) {
            if (!is_numeric($v) || $v < 0 || $v > 100) {
                $err[] = "Le pourcentage « $k » doit être compris entre 0 et 100.";
            }
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $err[] = "La date d'application est invalide.";
        }
        if ($err) {
            return [false, $err];
        }
        Db::run(
            'INSERT INTO parametres_salaire (date_application, taux_haut, taux_bas) VALUES (?, ?, ?)',
            [$date, (float) $haut, (float) $bas]
        );
        return [true, []];
    }

    public static function ajouterVersementMinimum(array $in): array
    {
        $moto = (int) ($in['moto_id'] ?? 0);
        $m    = $in['montant'] ?? '';
        $date = $in['date_application'] ?? '';
        $err = [];
        if (!$moto) { $err[] = 'La moto est obligatoire.'; }
        if (!is_numeric($m) || $m < 0) { $err[] = 'Le montant doit être un nombre positif ou nul.'; }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) { $err[] = "La date d'application est invalide."; }
        if ($err) {
            return [false, $err];
        }
        Db::run(
            'INSERT INTO versements_minimum (moto_id, montant, date_application) VALUES (?, ?, ?)',
            [$moto, (float) $m, $date]
        );
        return [true, []];
    }
}
