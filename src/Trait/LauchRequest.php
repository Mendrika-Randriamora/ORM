<?php

namespace Mendrika\MyOrm\Trait;

use Mendrika\MyOrm\Core\Database;

trait LauchRequest
{
    public static function pdo(): ?\PDO
    {
        return Database::connexion();
    }


    public function launch(array $request) 
    {
        $req = $request[0];
        $params = $request[1];
        $stmt = self::pdo()->prepare($req);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}