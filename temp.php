<?php
class Person{
    public function __construct($name){ //*constructor function
        echo "A new person and my name is {$name}.\n";
    }
}
$john = new Person("john");
$jones = new Person("jones");
$jemmy = new Person("jemmy");