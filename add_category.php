<?php
include 'config.php';

$user_id = $_SESSION['user_id'];
$name = $_POST['name'];

$conn->query("INSERT INTO categories(user_id,name)
VALUES($user_id,'$name')");

echo "Category Added!";
?>