<?php

namespace Mendrika\MyOrm\Core;

class Database 
{
    private static ?\PDO $pdo = null;
    private static string $dsn = "sqlite:db.sqlite";

    public static function connexion(): \PDO
    {
        if(!self::$pdo)
            self::$pdo = new \PDO(self::$dsn);

        return self::$pdo;
    }
}