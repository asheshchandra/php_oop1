<?php
class DailyAccount{
    public function __construct(public$deposit){
    }
    private $items = [];
    function addItem($name, $cost){
        $this->items[$name] = $cost;
    }
    function createReport(){
        echo "Initial Deposit was {$this->deposit}\n";
        $total = 0;
        foreach($this->items as $name => $cost){
            echo "{$name} - {$cost}\n";
            $total += $cost;
        }
        echo "----------------------\n";
        echo "Total Expense: {$total}\n";
        echo "Balance: " . ($this->deposit - $total) . "\n";
    }
}
$dailyAccount = new DailyAccount(2000);
$dailyAccount->addItem("Coffee", 300);
$dailyAccount->addItem("Alu", 100);
$dailyAccount->addItem("Dim", 110);
$dailyAccount->addItem("Murgi", 110);
$dailyAccount->createReport();
