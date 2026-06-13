<?php
class Expense implements JsonSerializable {
    // properties
    private int $ID ;
    private string $description ;
    private float $cost ;
    private string $createdAt ;
    private string $lastUpdatedAt ;
    // end properties

    // constructor
    public function __construct(int $ID , string $description , float $cost){
        $this->ID = $ID ;
        $this->description = $description ;
        $this->cost = $cost ;
        $this->createdAt = date("Y-m-d") ;
        $this->lastUpdatedAt = "";
    }
    // end constructor

    // Getters
    public function getID ():int{
        return $this->ID ;
    }
    public function getDescription ():string{
        return $this->description ;
    }
    public function getCost ():float{
        return $this->cost ; 
    }
    public function getCreationDate():string{
        return $this->createdAt ;
    }
    public function getlastUpdatedDate():string{
        return $this->lastUpdatedAt;
    }
    //end Getters

    // Setters
    public function setID(int $ID){
        if($ID > 0){
            $this->ID = $ID;
        }
    }
    public function setDescription(string $description):void{
        $this->description = $description;
    }
    public function setCost(float $cost):void{
        if($cost <=0){
            throw new InvalidArgumentException("The cost must be more than zero.");
        }
        $this->cost = $cost;
    }
    public function setLastUpdatedDate():void{
        $this->lastUpdatedAt = date("Y-m-d H:i");
    }
    // end Setters

    // json serializable
    public function jsonSerialize(){
        return [
            "ID" => $this->ID,
            "description" => $this->description,
            "cost" => $this->cost,
            "createdAt" => $this->createdAt,
            "lastUpdatedAt" => $this->lastUpdatedAt,
        ];
    }
    // end json serializable

    // convert from strclass to Expense class
    public static function fromArray(array $arr):self{
        $new = new self(
            $arr["ID"],
            $arr["description"],
            $arr["cost"],
        );
        $new->lastUpdatedAt= $arr["lastUpdatedAt"];
        $new->createdAt = $arr["createdAt"];
        return $new;
    }
}
?>