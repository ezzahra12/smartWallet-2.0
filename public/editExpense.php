<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require "../config/database.php";
require "../models/Finances.php";
require "../models/Expense.php";
require "../models/category.php";

$user_id = $_SESSION['user_id'];
$categoryobj= new Category();
$categories=$categoryobj->getAll();
$expenseObj = new Expense(0, "", "", 0, $user_id);
$expense=$expenseObj->get($_GET['id']);


/* ================= ADD INCOME ================= */
if (isset($_POST['edit_expense'])) {
    $id=$_POST['id'];
    $expense = new Expense(
        $_POST['amount'],
        $_POST['desp'],
        $_POST['date_expense'],
        $_POST['category_id'],
        $user_id
    );
    $expense->update($id);
    header("Location: home.php");
    exit;
}
   
    
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Modifier un expense</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-pink-50 p-8">

<h2 class="text-2xl font-bold mb-4">Modifier le revenu</h2>

<form action="" method="POST" class="space-y-4 bg-white p-6 rounded shadow w-96">

    <input type="hidden" name="id" value="<?= $_GET['id'] ?>">

    <div>
        <label>Date :</label>
        <input type="date" name="date_expense" 
               value="<?= $expense['date'] ?>" 
               class="border p-2 w-full rounded">
    </div>

    <div>
        <label>Description :</label>
        <input type="text" name="desp" 
               value="<?= $expense['description'] ?>" 
               class="border p-2 w-full rounded">
    </div>

    <div>
        <label>Montant :</label>
        <input type="number" name="amount"
               value="<?= $expense['amount'] ?>" 
               class="border p-2 w-full rounded">
    </div>
   <select name="category_id" >
                    <?php foreach ($categories as $cat){
                      echo " <option value='{$cat['id']}'>{$cat['name']}</option>" ;
                    
                    }
                ?>
                </select>
    <button name="edit_expense" class="bg-yellow-500 text-white px-4 py-2 rounded">Sauvegarder</button>
</form>

</body>











  