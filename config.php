<?php
$conn = new mysqli("localhost", "root", "", "expense_manager");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
session_start();
?>