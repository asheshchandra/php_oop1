<?php

class PetrolMilagesCalculator {
    public $pricePerLitre= 120;
    public $distance;
    public $totalFuelPrice;

    public function __construct( $distance, $totalFuelPrice) {
        $this->distance = $distance;
        $this->totalFuelPrice = $totalFuelPrice;
    }

    function calculateKMPL() {
        $totalFuel = $this->totalFuelPrice / $this->pricePerLitre;
        $milages = $this->distance / $totalFuel;
        echo "The vehicle's mileage is {$milages} KMPL and it runs on Petrol.\n";
    }
}

class OctaneMilagesCalculator {
    public $pricePerLitre = 140;
    public $distance;
    public $totalFuelPrice;

    public function __construct($distance, $totalFuelPrice) {
        $this->distance = $distance;
        $this->totalFuelPrice = $totalFuelPrice;
    }

    function calculateKMPL() {
        $totalFuel = $this->totalFuelPrice / $this->pricePerLitre;
        $milages = $this->distance / $totalFuel;
        echo "The vehicle's mileage is {$milages} KMPL and it runs on Octane.\n";
    }
}

$cal = new PetrolMilagesCalculator(200, 1000); //instantiate
$cal->calculateKMPL();

$cal2 = new OctaneMilagesCalculator(200, 1680); //instantiate
$cal2->calculateKMPL();
