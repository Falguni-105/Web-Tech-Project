<?php
session_start();
include("db.php");

$name = $_POST['name'];
$email= $_POST['email'];
$password = md5($_POST['password']);   // MUST match register

$sql = "SELECT * FROM users 
        WHERE email='$email' 
        AND password='$password'";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) == 1){

    $row = mysqli_fetch_assoc($result);
    $_SESSION['user_id'] = $row['id'];

    header("Location: dashboard.php");
    exit();

} else {
    echo "Invalid Login";
}
?>