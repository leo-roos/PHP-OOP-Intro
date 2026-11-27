<?php
namespace App\Models;

class Animal
{
    public $type;
    public $name;

    function set_details($type, $name) {
        $this->type = $type;
        $this->name = $name;
    }

    function get_details() {
        echo "Name: " . $this->name . ". Type: " . $this->type .".<br>";
    }
}


?>