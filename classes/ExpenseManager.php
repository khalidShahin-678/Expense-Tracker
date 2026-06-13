<?php
require "classes/helpers.php";
require "classes/StorageFile.php";
class ExpenseManager {
    // properties
    public array $Expenses;
    private int $nextIndex; // Next index
    private StorageFile $storage;
    private float $summary;
    // end properties

    // Constructor
    public function __construct(){
        $this->nextIndex = 1;
        $this->Expenses = array();
        $this->storage = new StorageFile();
        $this->summary =0;
    }
    // end Constructor

    // Getters
    public function getNextIndex():int{
        return $this->nextIndex;
    }
    public function getExpenses():array{
        return $this->Expenses;
    }
    public function getExpenseByID(int $ID):Expense|false{
        foreach($this->Expenses as $exp){
            if($exp->getID() === $ID)return $exp;
        }
        return false;
    }
    public function getSummary():float{
        return $this->summary;
    }
    // end Getters

    // Setters
    public function setNextIndex(int $nextIndex):void{
        if($nextIndex > 0)$this->nextIndex = $nextIndex;
    }
    // end Setters

    // CRUD methods

    // create an Expense (ADD) searchByID
    public function addExpense(string $description ,float $cost):void{
        // validation ID and cost?
        if($cost<=0)return;
        // end validation 
        $newExpense = new Expense($this->nextIndex,$description,$cost);
        array_push($this->Expenses,$newExpense);
        $this->nextIndex++;
        $this->summary += $cost;
    }
    public function deleteExpense($ID):bool{
        $index = 0;
        foreach($this->Expenses as $exp){
            if($exp->getID() === $ID)$index = $exp;
        }

        array_splice($this->Expenses,$index,1);
        return true;
    }
    public function updateDescription(int $ID ,string $description):bool{
        foreach($this->Expenses as $key => $exp){
            if($exp->getID() === $ID){
                $this->Expenses[$key]->setDescription($description);
                $this->Expenses[$key]->setLastUpdatedDate();
                return true;
            }
        }
        return false;
    }
    public function updateCost(int $ID , float $cost):bool{
        foreach($this->Expenses as $key => $exp){
            if($exp->getID() === $ID){
                $this->Expenses[$key]->summary += $cost - $this->Expenses[$key]->getCost();
                $this->Expenses[$key]->setCost($cost);
                $this->Expenses[$key]->setLastUpdatedDate();
                return true;
            }
        }
        return false;
    }

    public function save(){
        $this->storage->saveExpenses($this->Expenses,$this->nextIndex);
    }
    public function load(){
        $this->Expenses = array();
        $Expenses_temp = array();
        $this->storage->loadExpenses($Expenses_temp,$this->nextIndex);
        foreach($Expenses_temp as $exp){
            $newExpense = Expense::fromArray($exp);
            array_push($this->Expenses,$newExpense);
            $this->summary += $newExpense->getCost();
        }
    }
}   
?>