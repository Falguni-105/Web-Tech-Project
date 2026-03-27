<?php
include 'config.php';
if(session_status() === PHP_SESSION_NONE){session_start();}

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}

$user_id = $_SESSION['user_id'];

if(!isset($_GET['id'])){
    echo "No trip selected";
    exit;
}

$trip_id = intval($_GET['id']);

/* Get Trip Name */
$trip = $conn->query("SELECT name FROM categories WHERE id=$trip_id")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Trip Details</title>
<style>
body{
    font-family: Arial;
    padding:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th, td{
    padding:10px;
    border-bottom:1px solid #ddd;
    text-align:center;
}

th{
    background:#667eea;
    color:white;
}

.back{
    margin-bottom:20px;
    display:inline-block;
    padding:8px 15px;
    background:#007BFF;
    color:white;
    text-decoration:none;
    border-radius:5px;
}
</style>
</head>
<body>

<a href="dashboard.php" class="back">← Back</a>

<h2>Trip: <?php echo $trip['name']; ?></h2>

<table>
<tr>
    <th>Amount</th>
    <th>Date</th>
    <th>Description</th>
</tr>

<?php
$result = $conn->query("
SELECT amount, date, description 
FROM expenses 
WHERE category = $trip_id AND user_id=$user_id
ORDER BY date DESC
");

if($result->num_rows == 0){
    echo "<tr><td colspan='3'>No expenses found</td></tr>";
} else {
    while($row = $result->fetch_assoc()){
        echo "<tr>
                <td>₹ ".$row['amount']."</td>
                <td>".$row['date']."</td>
                <td>".$row['description']."</td>
              </tr>";
    }
}
?>

</table>

</body>
</html>