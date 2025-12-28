<?php
class DailyAccount{
    public function __construct(public$deposit){
    }
    private $items = [];
    private $total = 0;
    function addItem($name, $cost){
        $this->total += $cost;
        if($this->total > $this->deposit){
            echo "Error : Cannot add {$name}. Expense exceeds deposit limit.\n";
            $this->total -= $cost; // revert the addition
            return;
        }
        $this->items[$name] = $cost;
    }
    function createReport(){
        echo "Initial Deposit was {$this->deposit}\n";
        foreach($this->items as $name => $cost){
            echo "{$name} - {$cost}\n";
        }
        echo "----------------------\n";
        echo "Total Expense: {$this->total}\n";
        echo "Balance: " . ($this->deposit - $this->total) . "\n";
    }
}
$dailyAccount = new DailyAccount(1500);
$dailyAccount->addItem("Coffee", 300);
$dailyAccount->addItem("Alu", 100);
$dailyAccount->addItem("Dim", 110);
$dailyAccount->addItem("Murgi", 110);
$dailyAccount->addItem("Ghee", 800);
$dailyAccount->createReport();
