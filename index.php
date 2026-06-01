<?php

require_once "./vendor/autoload.php";

use Mendrika\MyOrm\Core\Builder;
use Mendrika\MyOrm\Models\User;

/**
 * 
 */

// $build = new Builder(
//     'users',
//     'SELECT'
// );

// $build->where("name", "=", "mendrika");

// $build = User::where("name", "=", "mendrika")
//             ->where("age", ">", "18")
//             ->get(["name", "age"]);

$build = User::all()->get();

print_r($build); 