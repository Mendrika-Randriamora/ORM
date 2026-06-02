<?php

require_once "./vendor/autoload.php";

use Mendrika\MyOrm\Models\User;

/**
 * 
 */

// $build = new Builder(
//     'users',
//     'SELECT'
// );

// $build->where("name", "=", "mendrika");

// $build = User::where("age", ">=", "18")
//             ->get(["name", "age"]);


// User::update()
//     ->where("name", "=", "moi")
//     ->set([
//         "name" => "mendrika",
//         "age" => 19
//     ]);

// $build = User::all();

// User::update([
//     "name" => "Moi",
// ])->where("name", "=", "mendrika")->set();

User::new([
    "name" => "wani",
    "age" => 16,
    "weight" => 55
]);


echo "---------------reponse------------\n";
// print_r($build); 