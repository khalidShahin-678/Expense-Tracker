<?php

class Helpers {
    // Search
    // Display 
    public static function display($arg){
        echo $arg;
    }
    public static function displayAll(array $Expenses){
        if(empty($Expenses)){
            echo "No Expenses founded .";
        }
        else {
            printf("%4s || %-40.40s || %-10.10s || %s || %s\n",
            "ID",
            "Description",
            "Cost",
            "Created At",
            "Last update"
            );
            foreach($Expenses as $exp){
                $desc = $exp->getDescription();
                if(strlen($exp->getDescription())>=40){
                    $desc = substr($exp->getDescription(),0,38) . "...";
                }
                printf("%04u || %-40.40s || %-10.2f || %s || %s\n",
                $exp->getID(),
                $desc,
                $exp->getCost(),
                $exp->getCreationDate(),
                $exp->getLastUpdatedDate()
                );
            }
        }
    }
    public static function displayHelper(){
        echo "invalid inputs\n";
        echo <<< "helper"
        ============================Helper================================
        Add :         (php expense-tracker add 'Description' 'Cost')
        update-cost : (php expense-tracker update-cost 'ID' 'Cost')
        update-desc : (php expense-tracker update-desc 'ID' 'Description')
        delete :      (php expense-tracker delete 'ID')
        list :        (php expense-tracker list)
        helper;
    }
}
?>