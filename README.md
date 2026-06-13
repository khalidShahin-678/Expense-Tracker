# Expense Tracker
## Description:
- This is a PHP (CLI) script for Tracking and Handling user Expenses by some of command,
i wrote this script to practise my (OOP , logic , file handling) and design skills .

## installation 
```bash
git clone https://github.com/khalidShahin-678/Expense_Tracker

cd expense-tracker
```

clone this repository to your computer and just run it on terminal like this 
```diff
php Expense-Tracker add "buy tomato" 20
```

___

### Features 
- add an Expense with a **description** and **cost**
- delete an Expense by ID
- update and Expense by ID
- view all Expenses 
- view all Expenses for a specific month 
- view a summary of all Expenses 
- view a summary of Expenses for a specific month
___   


#### Usage Examples :
1. Add an Expense

<code>php expense-tracker add "buy a cup of coffee" 35</code>
<pre>the record saved correctly with ID : 3</pre>

---
---

2. Delete an Expense

<code>php expense-tracker delete 5</code>
<pre>the record deleted successfully</pre>
---
---

3. Update an expense</li>

* edit description

<code>php expense-tracker update 5 description "buy a bottle of milk"</code>

<pre>the record updated successfully</pre>

* edit cost

<code>php expense-tracker update 3 cost 55</code>

<pre>the record updated successfully</pre>

---
---

4 . View all expenses

<code>php expense-tracker view all</code>

<pre>
ID | cost | description          | date
1  | 20   | buy a milk           | 2026-6-2
2  | 5    | buy a tomato         | 2026-6-2
4  | 2    | buy a potato         | 2026-6-3
5  | 15   | cost of barking      | 2026-6-4
</pre>

5. View a summary of all expenses 

<code>php expense-tracker view summary all</code>

<pre>Total costs is : 124$</pre>
</ol>

### File structure (storage):
the records of this script store on a json file with that structure :

```json
{
    "id":1,
    "description":"",
    "cost": 20,
    "createdAt":2026-6-3,
    "updatedAt":2026-6-5,
}
```

### Project structure : 

```text
Expense-Tracker/
├──expense-tracker.php
├──Expenses.json
├──classes/ 
│  ├──Expense.php
│  ├──ExpenseManager.php
│  ├──StorageFile.php
│  ├──helpers.php
│  ├──command.php
└─README.md
```

### Future improvements : 

* Storage expenses in database (MYSQL..etc)
* Add expense categories 
* Add export CSV file
* Add search functionality
* refactor it to be an API which can use in another APP

inspiration from :https://roadmap.sh/projects/expense-tracker
