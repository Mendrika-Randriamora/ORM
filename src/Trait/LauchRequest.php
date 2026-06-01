<?php

namespace Mendrika\MyOrm\Trait;

use Mendrika\MyOrm\Core\Database;

trait LauchRequest
{
    public static function pdo(): ?\PDO
    {
        return Database::connexion();
    }


    public function launch(string $request) 
    {
        $stmt =  $this->pdo()->query($request);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}