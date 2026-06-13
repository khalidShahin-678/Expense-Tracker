<?php
require "classes/Expense.php";
require "classes/ExpenseManager.php";
require "classes/command.php";

$manager = new ExpenseManager();
$manager->load();

$choice = command::valid_choice($argv,$argc);
echo "\n";
match ($choice) {
    'add' => $manager->addExpense($argv[2],$argv[3]),
    'delete' => $manager->deleteExpense($argv[2]),
    'update-cost'=> $manager->updateCost($argv[2],$argv[3]),
    'update-desc'=> $manager->updateDescription($argv[2],$argv[3]),
    'list' => Helpers::displayAll($manager->getExpenses()),
    'summary'=> Helpers::display($manager->getSummary()),
    default => Helpers::displayHelper()
};

echo "\nThe process $argv[1] Done successfully";
$manager->save();