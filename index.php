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

$build = User::where("age", ">=", "18")
            ->orderBy("age", "ASC")
            ->limit(2)
            ->get();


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

// User::new([
//     "name" => "wani",
//     "age" => 16,
//     "weight" => 55
// ]);

// User::delete(2);
// User::where("name", "=", "wani")
//     ->delete();

echo "---------------reponse------------\n";
print_r($build); 