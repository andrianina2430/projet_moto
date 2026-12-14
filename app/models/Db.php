<?php
namespace App\Models;

use DBConnect;
use PDO;

/** Petits utilitaires PDO partagés par les modèles. */
class Db
{
    public static function pdo(): PDO
    {
        return DBConnect::getConnection();
    }

    public static function all(string $sql, array $params = []): array
    {
        $st = self::pdo()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public static function scalar(string $sql, array $params = [])
    {
        $st = self::pdo()->prepare($sql);
        $st->execute($params);
        return $st->fetchColumn();
    }

    public static function run(string $sql, array $params = []): void
    {
        self::pdo()->prepare($sql)->execute($params);
    }
}
