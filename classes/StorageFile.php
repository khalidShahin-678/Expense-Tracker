<?php

class StorageFile{
    public function saveExpenses(array $Expenses , int $nextIndex){
        $data["Expenses"] = $Expenses;
        $data["nextIndex"] = $nextIndex;
        $json_data = json_encode($data,JSON_PRETTY_PRINT);
        file_put_contents("Expenses.json",$json_data);
    }
    public function loadExpenses(array &$Expenses_temp,int &$nextIndex){
        if(!file_exists("Expenses.json")){
            exit("File not founded");
        }
        $json_data = file_get_contents("Expenses.json");
        $data_as_array = json_decode($json_data,1);
        // var_dump($data_as_array["Expenses"]['0']);
        $nextIndex = (int) $data_as_array["nextIndex"];
        $Expenses_temp = $data_as_array["Expenses"];
    
    }
}
?>