<?php
include 'db.php';
session_start();

$user_id = $_SESSION['user_id'];

$month = $_POST['month'];
$year = $_POST['year'];
$amount = $_POST['amount'];

/* Check if already exists */
$check = mysqli_query($conn,
"SELECT * FROM budgets 
 WHERE user_id='$user_id' 
 AND month='$month' 
 AND year='$year'");

if(mysqli_num_rows($check) > 0){
    /* UPDATE */
    mysqli_query($conn,
    "UPDATE budgets 
     SET amount='$amount' 
     WHERE user_id='$user_id' 
     AND month='$month' 
     AND year='$year'");
}else{
    /* INSERT */
    mysqli_query($conn,
    "INSERT INTO budgets (user_id, month, year, amount)
     VALUES ('$user_id','$month','$year','$amount')");
}

header("Location: dashboard.php");
exit();
?>