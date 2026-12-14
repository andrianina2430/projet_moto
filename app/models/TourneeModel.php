<?php
namespace App\Models;

use DateTime;

class TourneeModel
{
    /** 50 dernières tournées saisies. */
    public static function dernieres(int $limit = 50): array
    {
        $limit = max(1, $limit);
        return Db::all(
            "SELECT t.id, t.debut, t.fin, m.immatriculation AS moto,
                    CONCAT(l.nom, ' ', l.prenom) AS livreur,
                    d.nom AS depot, z.nom AS zone, t.km, t.recette, t.carburant,
                    (t.recette - t.carburant) AS benefice
             FROM tournees t
             JOIN motos m    ON m.id = t.moto_id
             JOIN livreurs l ON l.id = t.livreur_id
             JOIN depots d   ON d.id = t.depot_id
             JOIN zones z    ON z.id = t.zone_id
             ORDER BY t.debut DESC, t.id DESC
             LIMIT $limit"
        );
    }

    private static function parseDate(?string $s): ?DateTime
    {
        if (!$s) {
            return null;
        }
        $d = DateTime::createFromFormat('Y-m-d\TH:i', $s)
            ?: DateTime::createFromFormat('Y-m-d H:i:s', $s)
            ?: DateTime::createFromFormat('Y-m-d H:i', $s);
        return $d ?: null;
    }

    /**
     * Valide et enregistre une tournée.
     * @return array [bool $ok, array $erreurs]
     */
    public static function creer(array $in): array
    {
        $err = [];

        foreach (['moto_id' => 'moto', 'livreur_id' => 'livreur', 'depot_id' => 'dépôt', 'zone_id' => 'zone'] as $k => $label) {
            if (empty($in[$k])) {
                $err[] = "Le champ « $label » est obligatoire.";
            }
        }
        $debut = self::parseDate($in['debut'] ?? null);
        $fin   = self::parseDate($in['fin'] ?? null);
        if (!$debut) { $err[] = 'Date et heure de début invalides.'; }
        if (!$fin)   { $err[] = 'Date et heure de fin invalides.'; }
        foreach (['recette' => 'recette', 'carburant' => 'carburant'] as $k => $label) {
            if (!isset($in[$k]) || $in[$k] === '' || !is_numeric($in[$k]) || (float) $in[$k] < 0) {
                $err[] = "Le montant « $label » doit être un nombre positif ou nul.";
            }
        }
        if ($err) {
            return [false, $err];
        }

        // Règles de gestion
        if ($fin <= $debut) {
            $err[] = 'La fin de la tournée doit être postérieure au début.';
        }
        if ($fin->format('Y-m-d') !== $debut->format('Y-m-d')) {
            $err[] = 'Une tournée doit commencer et finir le même jour.';
        }
        if ($err) {
            return [false, $err];
        }

        $moto = (int) $in['moto_id'];
        $liv  = (int) $in['livreur_id'];
        $dep  = (int) $in['depot_id'];
        $zone = (int) $in['zone_id'];
        $d    = $debut->format('Y-m-d H:i:s');
        $f    = $fin->format('Y-m-d H:i:s');
        $jour = $debut->format('Y-m-d');

        $km = Db::scalar('SELECT km FROM distances WHERE depot_id = ? AND zone_id = ?', [$dep, $zone]);
        if ($km === false || $km === null) {
            $err[] = 'Aucune distance définie pour ce couple dépôt / zone.';
        }

        // La moto est-elle en panne ce jour-là ?
        if ((int) Db::scalar(
            'SELECT COUNT(*) FROM pannes WHERE moto_id = ? AND date_debut <= ? AND date_fin >= ?',
            [$moto, $jour, $jour]
        ) > 0) {
            $err[] = 'Cette moto est en panne à cette date.';
        }

        // Chevauchement horaire : même moto ou même livreur
        if ((int) Db::scalar('SELECT COUNT(*) FROM tournees WHERE moto_id = ? AND debut < ? AND fin > ?', [$moto, $f, $d]) > 0) {
            $err[] = 'Cette moto effectue déjà une tournée sur cette plage horaire.';
        }
        if ((int) Db::scalar('SELECT COUNT(*) FROM tournees WHERE livreur_id = ? AND debut < ? AND fin > ?', [$liv, $f, $d]) > 0) {
            $err[] = 'Ce livreur effectue déjà une tournée sur cette plage horaire.';
        }

        // Un livreur ne change pas de moto en cours de journée (changement possible d'un jour à l'autre)
        if ((int) Db::scalar(
            'SELECT COUNT(*) FROM tournees WHERE livreur_id = ? AND DATE(debut) = ? AND moto_id <> ?',
            [$liv, $jour, $moto]
        ) > 0) {
            $err[] = 'Ce livreur utilise déjà une autre moto ce jour-là : il ne peut pas changer de moto en cours de journée.';
        }
        // Une moto n'a qu'un seul livreur par jour (le versement du jour lui est attribué)
        if ((int) Db::scalar(
            'SELECT COUNT(*) FROM tournees WHERE moto_id = ? AND DATE(debut) = ? AND livreur_id <> ?',
            [$moto, $jour, $liv]
        ) > 0) {
            $err[] = 'Cette moto est déjà conduite par un autre livreur ce jour-là.';
        }

        if ($err) {
            return [false, $err];
        }

        Db::run(
            'INSERT INTO tournees (moto_id, livreur_id, depot_id, zone_id, debut, fin, recette, carburant, km)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$moto, $liv, $dep, $zone, $d, $f, (float) $in['recette'], (float) $in['carburant'], $km]
        );
        return [true, []];
    }
}
