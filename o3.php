<?php

class MilagesCalculator {
    public $pricePerLitre;
    public $distance;
    public $totalFuelPrice;

    public function __construct($pricePerLitre, $distance, $totalFuelPrice) {
        $this->pricePerLitre = $pricePerLitre;
        $this->distance = $distance;
        $this->totalFuelPrice = $totalFuelPrice;
    }

    function calculateKMPL() {
        $totalFuel = $this->totalFuelPrice / $this->pricePerLitre;
        $milages = $this->distance / $totalFuel;
        echo "The vehicle's mileage is {$milages} KMPL.\n";
    }
}

$motorcycle = new MilagesCalculator(120, 200, 1000); //instantiate
$motorcycle->calculateKMPL();

$car = new MilagesCalculator(116, 200, 2000); //instantiate
$car->calculateKMPL();
