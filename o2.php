<?php

class MilagesCalculator {
    public $pricePerLitre;
    public $distance;
    public $totalFuelPrice;

    function calculateKMPL() {
        $totalFuel = $this->totalFuelPrice / $this->pricePerLitre;
        $milages = $this->distance / $totalFuel;
        echo "The vehicle's mileage is {$milages} KMPL.\n";
    }
}

$motorcycle = new MilagesCalculator();
$motorcycle->pricePerLitre = 120; // price per litre in currency
$motorcycle->distance = 200; // distance traveled in kilometers
$motorcycle->totalFuelPrice = 1000; // total fuel price in currency
$motorcycle->calculateKMPL();

$car = new MilagesCalculator();
$car->pricePerLitre = 116; // price per litre in currency
$car->distance = 200; // distance traveled in kilometers
$car->totalFuelPrice = 2000; // total fuel price in currency
$car->calculateKMPL();
