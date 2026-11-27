<?php
require_once 'src/Models/Animal.php';
use App\Models\Animal;

$animal = new Animal();
$animal->set_details("Dog", "Bertil");
print_r($animal->get_details());

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    test
</body>
</html>