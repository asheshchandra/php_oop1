<?php 
class Person {
    public $name;
    public $age;

    function introduce() {
        echo "Hi, I am {$this->name} and I am {$this->age} years old.\n";
    }
}

$john = new Person(); // *object
$john->name = "John Doe";
$john->age = 30;
$john->introduce();
// echo "Hi, I am {$john->name} and I am {$john->age} years old.\n"; //not able able

$jones = new Person(); // *object
$jones->name = "Jones Smith";
$jones->age = 25;
$jones->introduce();
// echo "Hello, I am {$jones->name} and I am {$jones->age} years old."; //not able able