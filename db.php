<?php
$conn = mysqli_connect("localhost", "root", "", "expense_manager");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}
?>