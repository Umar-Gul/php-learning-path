<?php

$user = [
    "id" => 1,
    "name" => "Umar Gul",
    "email" => "umar@gmail.com"
];

echo "<h2>print_r()</h2>";
echo "<pre>";
print_r($user);
echo "</pre>";

echo "<h2>var_dump()</h2>";
var_dump($user);

echo "<h2>die() example</h2>";

if ($user['id'] == 1) {
    die("Stopped here for debugging");
}

echo "This will not run";

?>