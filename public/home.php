<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require "../config/database.php";
require "../models/Finances.php";
require "../models/Income.php";
require "../models/Expense.php";
require "../models/category.php";

$user_id = $_SESSION['user_id'];
$incomeObj  = new Income(0, "", "", 0, $user_id);
$expenseObj = new Expense(0, "", "", 0, $user_id);
$categoryobj= new Category();
/* ================= ADD INCOME ================= */
if (isset($_POST['add_income'])) {
    $income = new Income(
        $_POST['montant'],
        $_POST['description'],
        $_POST['date'],
        $_POST['category_id'],
        $user_id
    );
    $income->create();
    header("Location: home.php");
    exit;
}


if(isset($_POST['delete_income'])){
    $id=$_POST['id'];
    echo "hiiiii : " . $id;
    $incomeObj->delete($id);
}

if(isset($_POST['delete_expense'])){
    $id=$_POST['id'];
    $expenseObj->delete($id);
    
}


/* ================= ADD EXPENSE ================= */
if (isset($_POST['add_expense'])) {
    $expense = new Expense(
        $_POST['montantEx'],
        $_POST['descriptionEx'],
        $_POST['dateEx'],
        $_POST['category_id'],
        $user_id
    );
    $expense->create();
    header("Location: home.php");
    exit;
}

/* ================= FETCH DATA ================= */

$categories=$categoryobj->getAll();

$incomes   = $incomeObj->getAll();
$expenses  = $expenseObj->getAll();
$incCat = $incomeObj->getAvailableCa();
$expCat  = $expenseObj->getAvailableCa();


$totalIncome  = $incomeObj->getTotal();
$totalExpense = $expenseObj->getTotal();
$solde = $totalIncome - $totalExpense;

$valuesIN = $incomeObj->getAmounts();
$valuesEX = $expenseObj->getAmounts();
if(isset($_POST['filterInc'])){
    $category_id=$_POST['filterInc'];
    if($category_id==="all"){
       $incomes= $incomeObj->getAll(); 

    }
    else if ($category_id){
       $incomes= $incomeObj->filter($category_id); 
      
    }
    
    }

    if(isset($_POST['filterExp'])){
    $category_id=$_POST['filterExp'];
    if($category_id==="all"){
       $expenses= $expenseObj->getAll(); 

    }
    else if ($category_id){
       $expenses= $expenseObj->filter($category_id); 
      
    }
    
    }
    
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SmartWallet Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <div class="w-64 bg-gray-800 text-white p-6">
        <h1 class="text-2xl font-bold mb-8">SmartWallet</h1>

        <!-- Income Chart -->
        <div class="bg-white text-black rounded p-3 mb-6">
            <h2 class="text-center font-bold text-sm mb-2">Revenus</h2>
            <canvas id="incomeChart"></canvas>
        </div>

        <!-- Expense Chart -->
        <div class="bg-white text-black rounded p-3">
            <h2 class="text-center font-bold text-sm mb-2">Dépenses</h2>
            <canvas id="expenseChart"></canvas>
        </div>
    </div>

    <!-- MAIN -->
    <div class="flex-1 p-6">

        <div class="flex justify-between mb-6">
            <h2 class="text-3xl font-bold">Dashboard</h2>
            <p class="text-gray-600">Welcome 👋 <?= $_SESSION['username'] ?></p>
        </div>

        <!-- STATS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white p-6 rounded shadow">
                <h3>Total Revenus</h3>
                <p class="text-2xl font-bold text-green-600"><?= $totalIncome ?></p>
            </div>

            <div class="bg-white p-6 rounded shadow">
                <h3>Total Dépenses</h3>
                <p class="text-2xl font-bold text-red-600"><?= $totalExpense ?></p>
            </div>

            <div class="bg-white p-6 rounded shadow">
                <h3>Solde</h3>
                <p class="text-2xl font-bold"><?= $solde ?></p>
            </div>
        </div>

        <!-- TABLES -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- INCOMES -->
            <div class="bg-white p-4 rounded shadow">
                <h3 class="font-bold mb-3">Revenus</h3>
                <form onChange="this.submit()" method="POST">
                    <select name="filterInc">
                        <option value="">caterory</option>
                        <option value="all">All</option>
                    <?php foreach ($incCat as $cat ) {
                   echo "
                   <option  value={$cat['category_id']}>{$cat['name']}</option>";
              }
                    ?>
                    </select>
                </form>

                
                <table class="w-full text-sm">
                    <tr class="bg-gray-200">
                        <th>Date</th><th>Description</th><th>Montant</th> <th>categorie</th> <th>action</th>
                    </tr>
                    <?php  foreach ($incomes as $i): ?>

                        <tr>
                            <td><?= $i['date'] ?></td>
                            <td><?= $i['description'] ?></td>
                            <td><?= $i['amount'] ?></td>
                            <td><?= $i['name'] ?></td>
                            <td class='px-4 py-2 flex gap-2'>
                             <form  method='POST'>
                            <input name='id' type='text' class='hidden' value='<?= $i['id'] ?>'/>
                            <button name='delete_income' type='submit' class='bg-red-600 text-white px-2 py-1 rounded'>Supprimer</button>
                            </form>
                            <a href="editIncome.php?id=<?= $i['id'] ?>"  class='bg-yellow-500 text-white px-2 py-1 rounded'>Modifier</a>
                                </td>
                        </tr>
                    <?php endforeach; ?>

                </table>
            </div>

            <!-- EXPENSES -->
            <div class="bg-white p-4 rounded shadow">
                <h3 class="font-bold mb-3">Dépenses</h3>
                <form onChange="this.submit()" method="POST">
                    <select name="filterExp">
                        <option value="">caterory</option>
                        <option value="all">All</option>
                    <?php foreach ($expCat as $cat ) {
                   echo "
                   <option  value={$cat['category_id']}>{$cat['name']}</option>";
              }
                    ?>
                    </select>
                </form>
                <table class="w-full text-sm">
                    <tr class="bg-gray-200">
                        <th>Date</th><th>Description</th><th>Montant</th><th>categorie</th><th>action</th>
                    </tr>
                    <?php foreach ($expenses as $e): ?>
                        <tr>
                            <td><?= $e['date'] ?></td>
                            <td><?= $e['description'] ?></td>
                            <td><?= $e['amount'] ?></td>
                            <td><?= $e['name'] ?></td>
                            <td class='px-4 py-2 flex gap-2'>
                             <form  method='POST'>
                            <input name='id' type='text' class='hidden' value='<?= $e['id'] ?>'/>
                            <button name='delete_expense' type='submit' class='bg-red-600 text-white px-2 py-1 rounded'>Supprimer</button>
                            </form>
                            <a href="editExpense.php?id=<?= $e['id'] ?>"  class='bg-yellow-500 text-white px-2 py-1 rounded'>Modifier</a>
                                </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>

        <!-- ADD FORMS -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">

            <!-- ADD INCOME -->
            <form method="POST" class="bg-white p-6 rounded shadow">
                <h3 class="font-bold mb-3">Ajouter Revenu</h3>
                <input type="date" name="date" class="border p-2 w-full mb-2">
                <input type="text" name="description" placeholder="Description" class="border p-2 w-full mb-2">
                <input type="number" name="montant" placeholder="Montant" class="border p-2 w-full mb-2">
                <select name="category_id" >
                    <?php foreach ($categories as $cat){
                      echo " <option value='{$cat['id']}'>{$cat['name']}</option>" ;
                    
                    }
                ?>
                </select>
                <button name="add_income" class="bg-blue-600 text-white w-full py-2 rounded">
                    Ajouter
                </button>
            </form>

            <!-- ADD EXPENSE -->
            <form method="POST" class="bg-white p-6 rounded shadow">
                <h3 class="font-bold mb-3">Ajouter Dépense</h3>
                <input type="date" name="dateEx" class="border p-2 w-full mb-2">
                <input type="text" name="descriptionEx" placeholder="Description" class="border p-2 w-full mb-2">
                <input type="number" name="montantEx" placeholder="Montant" class="border p-2 w-full mb-2">
                 <select name="category_id" >
                    <?php foreach ($categories as $cat){
                      echo " <option value='{$cat['id']}'>{$cat['name']}</option>" ;
                    
                    }
                ?>
                </select>
                <button name="add_expense" class="bg-red-600 text-white w-full py-2 rounded">
                    Ajouter
                </button>
            </form>

        </div>
    </div>
</div>

<script>
const incomes  = <?= json_encode($valuesIN) ?>;
const expenses = <?= json_encode($valuesEX) ?>;

new Chart(document.getElementById("incomeChart"), {
    type: 'bar',
    data: { labels: incomes.map((_,i)=>i+1), datasets: [{ data: incomes }] },
    options: { plugins:{legend:{display:false}} }
});

new Chart(document.getElementById("expenseChart"), {
    type: 'bar',
    data: { labels: expenses.map((_,i)=>i+1), datasets: [{ data: expenses }] },
    options: { plugins:{legend:{display:false}} }
});
</script>

</body>
</html>
