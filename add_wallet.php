<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['add_wallet'])){

    $amount = $_POST['amount'];
    $user_id = $_SESSION['user_id'];

    $sql = "UPDATE users 
            SET wallet = wallet + $amount 
            WHERE id = $user_id";

    if(mysqli_query($conn,$sql)){
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error: ".mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add To Wallet</title>

<style>
body{
font-family: Arial;
background:#f4f6f9;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.container{
background:white;
padding:30px;
border-radius:10px;
width:300px;
box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

input{
width:100%;
padding:10px;
margin:10px 0;
border-radius:5px;
border:1px solid #ccc;
}

button{
width:100%;
padding:12px;
background:#4CAF50;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
}

button:hover{
background:#45a049;
}
</style>

</head>

<body>

<div class="container">

<h2>Add Money</h2>

<form method="POST">

<input type="number" name="amount" placeholder="Enter Amount" required>

<button type="submit" name="add_wallet">Add To Wallet</button>

</form>

</div>

</body>
</html>