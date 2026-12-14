<?php
namespace App\Models;

class ReferentielModel
{
    public static function motos(): array
    {
        return Db::all('SELECT id, immatriculation, modele FROM motos ORDER BY immatriculation');
    }

    public static function livreurs(): array
    {
        return Db::all("SELECT id, nom, prenom, CONCAT(nom, ' ', prenom) AS libelle FROM livreurs ORDER BY nom, prenom");
    }

    public static function depots(): array
    {
        return Db::all('SELECT id, nom FROM depots ORDER BY nom');
    }

    public static function zones(): array
    {
        return Db::all('SELECT id, nom FROM zones ORDER BY nom');
    }

    public static function distances(): array
    {
        return Db::all(
            'SELECT d.nom AS depot, z.nom AS zone, di.km
             FROM distances di
             JOIN depots d ON d.id = di.depot_id
             JOIN zones  z ON z.id = di.zone_id
             ORDER BY d.nom, z.nom'
        );
    }
}
