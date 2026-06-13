<?php

class Command {
    public static function valid_choice(array $values ,int $count):string|false{
        if(isset($values[1])){
        switch (strtolower($values[1])){
            case 'add':
                return ($count === 4 && is_numeric($values[3]))?'add':false;
                break;
            case "delete":
                return (is_numeric($values[2]) )?'delete':false;
                break;
            case "update-cost":
                return ($count === 4 && is_numeric($values[2])&&is_numeric($values[3]) )?'update-cost':false;
                break;
            case "update-desc":
                return ($count === 4 && is_numeric($values[2]) )?'update-desc':false;
                break;
            case "list":
                return ($count === 2)?"list":false;
            case "summary":
                return ($count === 2)?"summary":false;
        }
        }
        return false;
    }
}