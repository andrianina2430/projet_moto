<?php

class DBConnect
{
    private const HOST     = '127.0.0.1';
    private const PORT     = '3306';
    private const DATABASE = 'MOTO';
    private const USER     = 'root';
    private const PASSWORD = '';         

    private static ?PDO $pdo = null;

    public static function getConnection(): PDO
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        if (!extension_loaded('pdo_mysql')) {
            throw new RuntimeException(
                "L'extension PHP « pdo_mysql » n'est pas activée : décommentez « extension=pdo_mysql » dans "
                . (php_ini_loaded_file() ?: 'le php.ini de votre PHP') . '.'
            );
        }

        $dsn = 'mysql:host=' . self::HOST . ';port=' . self::PORT
             . ';dbname=' . self::DATABASE . ';charset=utf8mb4';

        try {
            self::$pdo = new PDO($dsn, self::USER, self::PASSWORD, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Connexion MySQL impossible (utilisateur « ' . self::USER . ' », mot de passe vide). '
                . 'Vérifiez que MySQL est démarré dans XAMPP et que la base « ' . self::DATABASE
                . ' » existe (sql/create_tables.sql). Détail : ' . $e->getMessage(),
                0,
                $e
            );
        }

        return self::$pdo;
    }
    public static function test(): bool
    {
        return self::getConnection()->query('SELECT 1')->fetchColumn() == 1;
    }
}