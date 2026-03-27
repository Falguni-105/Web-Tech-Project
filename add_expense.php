<?php
include 'db.php';
session_start();
echo $_SESSION['user_id'];
$user_id = $_SESSION['user_id'];

$amount = $_POST['amount'];
$category = $_POST['category'];
$date = $_POST['date'];
$description = $_POST['description'];

$conn->query("
INSERT INTO expenses (user_id, category, amount, date, description)
VALUES ($user_id, '$category', '$amount', '$date', '$description')
");


/* Deduct Wallet Balance */
mysqli_query($conn,"UPDATE users
SET wallet = wallet - $amount 
WHERE id = '$user_id'");

header("Location: dashboard.php");

?>