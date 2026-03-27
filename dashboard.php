<?php
include 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$user_id = $_SESSION['user_id'];

$user = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();

$currentMonth = date('F');
$currentYear = date('Y');

$budgetData = $conn->query("SELECT amount FROM budgets WHERE user_id=$user_id AND month='$currentMonth' AND year=$currentYear");
$budget = ($budgetData->num_rows>0)?$budgetData->fetch_assoc()['amount']:0;

$spentQuery = $conn->query("SELECT SUM(amount) as total FROM expenses WHERE user_id=$user_id AND MONTH(`date`)=MONTH(CURDATE())");
$spent = $spentQuery->fetch_assoc()['total'] ?? 0;

/* ===== REWARD SYSTEM START ===== */

$badges = [];
$totalCoins = 0;

$currentMonth = date('F');
$currentYear = date('Y');

/* 🔥 CHECK LAST DAY OF MONTH */
$isLastDay = (date('d') == date('t'));

/* Get last month spending */
$lastMonthData = $conn->query("
SELECT SUM(amount) as total 
FROM expenses 
WHERE user_id=$user_id 
AND MONTH(date)=MONTH(CURDATE()-INTERVAL 1 MONTH)
");

$lastMonth = $lastMonthData->fetch_assoc()['total'] ?? 0;

/* Calculate badges (ONLY FOR DISPLAY DURING MONTH) */
if($spent < $budget){
    $badges[] = "🥉 Saver";
}

if($budget > 0 && $spent < ($budget * 0.8)){
    $badges[] = "🥈 Smart Saver";
}

if($spent < $lastMonth){
    $badges[] = "🥇 Master Saver";
}

/* ===== REWARD SYSTEM END ===== */
/* ===== FINAL REWARD ON LAST DAY ===== */

if($isLastDay){

    $rewardBadges = [];
    $coins = 0;

    if($spent < $budget){
        $rewardBadges[] = "🥉 Saver";
        $coins += 5;
    }

    if($budget > 0 && $spent < ($budget * 0.8)){
        $rewardBadges[] = "🥈 Smart Saver";
        $coins += 10;
    }

    if($spent < $lastMonth){
        $rewardBadges[] = "🥇 Master Saver";
        $coins += 15;
    }

    /* Check already rewarded */
    $check = $conn->query("
    SELECT * FROM rewards 
    WHERE user_id=$user_id 
    AND month='$currentMonth' 
    AND year=$currentYear
    ");

    if($check->num_rows == 0){

        foreach($rewardBadges as $b){
            $conn->query("
            INSERT INTO rewards (user_id, badge_name, month, year)
            VALUES ($user_id, '$b', '$currentMonth', $currentYear)
            ");
        }

        /* Add coins ONCE */
        $conn->query("
        UPDATE users 
        SET coins = coins + $coins 
        WHERE id=$user_id
        ");
    }
}

$monthlyData = [];

for($i=1; $i<=12; $i++){
    $query = $conn->query("
        SELECT SUM(amount) as total 
        FROM expenses 
        WHERE user_id=$user_id 
        AND MONTH(date)=$i
        AND YEAR(date)=YEAR(CURDATE())
    ");

    $row = $query->fetch_assoc();
    $monthlyData[] = $row['total'] ?? 0;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
/* body{
    font-family:'Times New Roman';
}
.buttons {
    display: flex;
    justify-content: space-evenly;
    flex-wrap: wrap;
    margin: 2px 0;
    gap: 10px;
}

.buttons button {
    padding: 10px 20px;
    font-size: 16px;
    cursor: pointer;
    border: none;
    border-radius: 5px;
    background-color: #007BFF;
    color: white;
    transition: background 0.3s;
}

.buttons button:hover {
    background-color: #0056b3;
}
.popup{
display:none;
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.4);
justify-content:center;
align-items:center;
}

.popup-content{
background:white;
padding:25px;
border-radius:10px;
width:300px;
text-align:center;
}

.popup-content input{
width:90%;
padding:10px;
margin:10px 0;
border:1px solid #ccc;
border-radius:5px;
}

.popup-content button{
margin-top:10px;
padding:10px 15px;
border:none;
background:#667eea;
color:white;
border-radius:5px;
cursor:pointer;
}
.dashboard-row{
    display:flex;
    gap:20px;
    margin-top:20px;
    flex-wrap:wrap;
}

.charts{
    flex:2;
    background:white;
    padding:15px;
    border-radius:10px;
}

.recent-expenses{
    flex:1;
    background:white;
    padding:15px;
    border-radius:10px;
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
}

.recent-expenses table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
}

.recent-expenses th,
.recent-expenses td{
    padding:8px;
    border-bottom:1px solid #ddd;
    text-align:center;
}

.recent-expenses th{
    background:#667eea;
    color:white;
}
.receipt-list {
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    margin-top:10px;
    justify-content:center;
}

.receipt-img {
    width:100px;
    height:100px;
    object-fit:cover;
    border-radius:8px;
    cursor:pointer;
    box-shadow:0 2px 6px rgba(0,0,0,0.2);
}
.badge {
    background: gold;
    color: black;
    padding: 6px 12px;
    margin: 5px;
    border-radius: 20px;
    display: inline-block;
    font-size: 14px;
} */
/* ===== BASE STYLES ===== */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #EBF0F9; /* Thoda aur clean light background */
    margin: 0;
    color: #2B3674;
}

/* HEADER (Colorful Gradient) */
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 30px;
    background: linear-gradient(135deg, #1E1B4B 0%, #4318FF 100%);
    box-shadow: 0 4px 20px rgba(43, 54, 116, 0.15);
    color: #ffffff;
}

header h2 {
    margin: 0;
    color: #ffffff;
    letter-spacing: 0.5px;
}

header a {
    color: #C7D2FE;
    text-decoration: none;
    font-weight: 600;
    padding: 8px 16px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 6px;
    transition: 0.3s;
}

header a:hover {
    color: #ffffff;
    background: rgba(255, 255, 255, 0.25);
}

/* TOP CARDS */
.top-cards {
    display: flex;
    gap: 20px;
    padding: 20px;
    flex-wrap: wrap;
}

.card {
    flex: 1;
    min-width: 220px;
    border-radius: 12px;
    padding: 24px;
    color: #2B3674;
    box-shadow: 0 10px 30px rgba(43, 54, 116, 0.06);
    position: relative;
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
}

/* Colored Cards with Soft Tints */
.card:nth-child(1) { background: linear-gradient(135deg, #ffffff 60%, #EEF2FF 100%); } /* Wallet - Soft Blue Tint */
.card:nth-child(2) { background: linear-gradient(135deg, #ffffff 60%, #FFFBEB 100%); } /* Budget - Soft Orange Tint */
.card:nth-child(3) { background: linear-gradient(135deg, #ffffff 60%, #ECFDF5 100%); } /* Rewards - Soft Green Tint */

/* Top Colored Borders for Cards */
.card:nth-child(1)::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: #4318FF; }
.card:nth-child(2)::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: #F59E0B; }
.card:nth-child(3)::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: #10B981; }

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 14px 40px rgba(43, 54, 116, 0.12);
}

.medal {
    text-align: center;
}

/* BUTTONS (Colorful) */
.buttons {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    margin: 15px;
    gap: 12px;
}

.buttons button {
    padding: 10px 20px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    border-radius: 8px;
    background: linear-gradient(135deg, #6366F1, #4318FF);
    color: #ffffff;
    transition: 0.3s;
    box-shadow: 0 4px 10px rgba(67, 24, 255, 0.2);
}

.buttons button:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 15px rgba(67, 24, 255, 0.4);
    background: linear-gradient(135deg, #4F46E5, #3730A3);
}

/* DASHBOARD */
.dashboard-row {
    display: flex;
    gap: 20px;
    margin: 20px;
    flex-wrap: wrap;
}

.charts {
    flex: 1; /* Changed from 2 to 1 to make it smaller */
    background: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 10px 30px rgba(43, 54, 116, 0.06);
}

.recent-expenses {
    flex: 2; /* Changed from 1 to 2 to give table more space */
    background: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 10px 30px rgba(43, 54, 116, 0.06);
}

/* TABLE (Colored Header) */
.recent-expenses table {
    width: 100%;
    border-collapse: collapse;
}

.recent-expenses th {
    background: #EEF2FF; /* Soft Indigo Background */
    color: #4318FF; /* Darker Indigo Text */
    font-size: 13px;
    text-transform: uppercase;
    border-bottom: 2px solid #C7D2FE;
    border-radius: 6px 6px 0 0;
}

.recent-expenses td, .recent-expenses th {
    padding: 14px 10px;
    text-align: center;
}

.recent-expenses td {
    border-bottom: 1px solid #F1F5F9;
    color: #2B3674;
    font-weight: 500;
}

.recent-expenses tr:hover td {
    background: #F8FAFC;
    color: #4318FF;
}

/* BADGES */
.badge {
    background: linear-gradient(135deg, #F59E0B, #D97706);
    color: #ffffff;
    padding: 6px 14px;
    margin: 5px;
    border-radius: 6px;
    display: inline-block;
    font-size: 13px;
    font-weight: bold;
    border: none;
    box-shadow: 0 4px 10px rgba(245, 158, 11, 0.3);
}

/* MODALS */
.modal, .popup {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(4px);
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.modal-content, .popup-content {
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    width: 320px;
    text-align: center;
    box-shadow: 0 20px 40px rgba(43, 54, 116, 0.1);
}

.modal-content input,
.modal-content select,
.modal-content textarea,
.popup-content input {
    width: 90%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
    outline: none;
}

.modal-content input:focus, .popup-content input:focus {
    border-color: #4318FF;
}

.modal-content button {
    margin-top: 10px;
    padding: 10px 15px;
    border: none;
    background: #4318FF;
    color: white;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
    font-weight: 600;
}

.modal-content button:hover {
    background: #2B3674;
    transform: translateY(-2px);
}

/* RECEIPTS */
.receipt-img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 10px;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(43, 54, 116, 0.1);
    transition: 0.3s;
    border: 2px solid #F4F7FE;
}

.receipt-img:hover {
    transform: translateY(-4px);
    border-color: #4318FF;
}

/* CLOSE BUTTON */
.close {
    cursor: pointer;
    font-size: 20px;
    float: right;
    color: #A3AED1;
}
.close:hover { color: #2B3674; }
</style>
</head>
<body>

<header>
<h2>ExpenseManager</h2>
<div>User: <?php echo $user['name']; ?> | 
<a id="log" href="logout.php">&#128100;</a></div>
</header>

<div class="top-cards">
    <div class="card">Wallet : ₹ <?php echo $user['wallet']; ?></div>
    <div class="card">
        Budget : ₹ <?php echo $budget; ?><br>
        Spent : ₹ <?php echo $spent; ?>
    </div>
    <div class="card medal">
    <h3>Rewards</h3>

    <?php
    if(empty($badges)){
        echo "No rewards yet";
    } else {
        foreach($badges as $b){
            echo "<div class='badge'>$b</div>";
        }
    }
    ?>

    <h4>Coins: <?php echo $user['coins']; ?></h4>
</div>
</div>

<div class="buttons">
<button onclick="openWallet()">+ Add To Wallet</button>
<button onclick="openModal('expenseModal')">+ Add Expense</button>
<button onclick="openModal('receipt')">+ Add Receipt</button>
<button onclick="openModal('trip')">+ Add Trip</button>
<button onclick="openModal('budget')">+ Update Budget</button>
</div>

<div class="dashboard-row">

    <!-- Charts Section -->
    <div class="charts">
        <canvas id="barChart"></canvas>
        <canvas id="donutChart"></canvas>
    </div>
    
    <!-- Recent Expenses Section -->
    <div class="recent-expenses">
        <h3>Recent Expenses</h3>
        <table>
            <tr>
                <th>Category</th>
                <th>Amount</th>
                <th>Date</th>
            </tr>

            <?php
            $result = $conn->query("
            SELECT e.amount, e.date, c.name AS category
            FROM expenses e
            JOIN categories c ON e.category = c.id
            WHERE e.user_id = $user_id
            ORDER BY e.date DESC
            LIMIT 5
            ");

            while($row = $result->fetch_assoc()){
                echo "<tr>
                        <td>".$row['category']."</td>
                        <td>₹ ".$row['amount']."</td>
                        <td>".$row['date']."</td>
                      </tr>";
            }
            ?>
        </table>
    </div>
</div>

<div>
    <h3>Your Trips</h3>

<div class="recent-expenses">
<table>
    <tr>
        <th>Trip Name</th>
        <th>Transactions</th>
    </tr>

<?php
$trips = $conn->query("
SELECT * FROM categories 
WHERE user_id=$user_id AND type='trip'
");

while($t = $trips->fetch_assoc()){

    $count = $conn->query("
    SELECT COUNT(*) as total 
    FROM expenses 
    WHERE category=".$t['id']."
    ")->fetch_assoc()['total'];

    echo "<tr onclick=\"window.location.href='trip_details.php?id=".$t['id']."'\" style='cursor:pointer'>
            <td>".$t['name']."</td>
            <td>".$count."</td>
          </tr>";
}
?>

</table>
</div>
</div>

<script src="script.js"></script>


<div id="trip" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('trip')">&times;</span>
    <h2>Create Trip</h2>

    <form action="add_trip.php" method="POST">
        <input type="text" name="trip_name" placeholder="Enter trip name" required>
        <button type="submit">Create Trip</button>
    </form>
  </div>
</div>

<div id="receipt" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('receipt')">&times;</span>
    <h2>Upload Receipt</h2>

    <form action="add_receipt.php" method="POST" enctype="multipart/form-data">

        <label>Select Image</label>
        <input type="file" name="receipt" accept="image/*" required>

        <button type="submit">Upload</button>
        <button type="button" onclick="openModal('viewReceipts')">
    View Uploaded Receipts
</button>
    </form>
  </div>
</div>

<div id="viewReceipts" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('viewReceipts')">&times;</span>
    <h2>Your Receipts</h2>

    <div class="receipt-list">

    <?php
    $r = $conn->query("SELECT * FROM receipts WHERE user_id=$user_id ORDER BY id DESC");

    while($row = $r->fetch_assoc()){
        echo "<img src='".$row['file_path']."' class='receipt-img'>";
    }
    ?>

    </div>
  </div>
</div>

<!-- Update Budget Modal -->
<div id="budget" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('budget')">&times;</span>
    <h2>Update Budget</h2>

    <form action="update_budget.php" method="POST">

        <label>Month</label>
        <select name="month" required>
            <option value="January">January</option>
            <option value="February">February</option>
            <option value="March">March</option>
            <option value="April">April</option>
            <option value="May">May</option>
            <option value="June">June</option>
            <option value="July">July</option>
            <option value="August">August</option>
            <option value="September">September</option>
            <option value="October">October</option>
            <option value="November">November</option>
            <option value="December">December</option>
        </select>

        <label>Year</label>
        <input type="number" name="year" value="<?php echo date('Y'); ?>" required>

        <label>Amount</label>
        <input type="number" name="amount" placeholder="Enter budget" required>

        <button type="submit">Save Budget</button>
    </form>
  </div>
</div>
<!-- Add Expense Modal -->
<div id="expenseModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('expenseModal')">&times;</span>
    <h2>Add Expense</h2>

    <form id="expenseForm" action="add_expense.php" method="POST">

        <!-- Category Dropdown -->
        <label>Category</label>
        <div class="category-row">
            <select name="category" id="categorySelect" required>
                <?php
                $cats = $conn->query("SELECT * FROM categories WHERE user_id=$user_id");
                while($row = $cats->fetch_assoc()){
                    echo "<option value='".$row['id']."'>".$row['name']."</option>";
                }
                ?>
            </select>
            <button type="button" onclick="showAddCategory()">+</button>
        </div>

        <!-- Hidden Add Category Field -->
        <div id="newCategoryBox" style="display:none;">
            <input type="text" id="newCategoryName" placeholder="New Category">
            <button type="button" onclick="addCategory()">Add</button>
        </div>

        <label>Amount</label>
        <input type="number" name="amount" placeholder="Enter amount" required>

        <label>Date</label>
        <input type="date" name="date"
               value="<?php echo date('Y-m-d'); ?>" required>

        <label>Description</label>
        <textarea name="description" placeholder="Optional Description / Category for Trip"></textarea>

        <button type="submit" class="save-btn">Save Expense</button>
    </form>
  </div>
</div>
<div id="walletPopup" class="popup">
<div class="popup-content">
<h3>Add Money To Wallet</h3>
<form action="add_wallet.php" method="POST">
<input type="number" name="amount" placeholder="Enter amount" required>
<button type="submit" name="add_wallet">Add</button>
<button type="button" onclick="closeWallet()">Cancel</button>
</form>
</div>
</div>

<div id="tripModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('tripModal')">&times;</span>
    <h2 id="tripTitle">Trip Details</h2>

    <div id="tripData">
        Loading...
    </div>
  </div>
</div>
<script>
function openWallet(){
document.getElementById("walletPopup").style.display="flex";
}

function closeWallet(){
document.getElementById("walletPopup").style.display="none";
}
</script>

<script>
/* Data from PHP */
const monthlyExpenses = <?php echo json_encode($monthlyData); ?>;
const budget = <?php echo $budget; ?>;
const spent = <?php echo $spent; ?>;

/* BAR CHART */
const ctx1 = document.getElementById('barChart').getContext('2d');

new Chart(ctx1, {
    type: 'bar',
    data: {
        labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        datasets: [{
            label: 'Monthly Expenses',
            data: monthlyExpenses,
            borderWidth: 1
        }]
    },
    options: {
        responsive: true
    }
});

let dataValues = [];
let colors = [];

/* CASE 1: within budget */
if(spent <= budget){
    dataValues = [spent, budget - spent];
    colors = ['green', '#ccc'];
}

/* CASE 2: overspent */
else{
    let overspent = spent - budget;
    let green = budget - overspent;

    if(green < 0) green = 0;

    dataValues = [green, overspent];
    colors = ['green', 'red'];
}

const ctx2 = document.getElementById('donutChart').getContext('2d');

/* 🔥 IMPORTANT: destroy old chart */
if(window.donutChartInstance){
    window.donutChartInstance.destroy();
}

/* create new chart */
window.donutChartInstance = new Chart(ctx2, {
    type: 'doughnut',
    data: {
        datasets: [{
            data: dataValues,
            backgroundColor: colors
        }]
    },
    options: {
        responsive: true
    }
});



</script>
</body>
</html>
