<?php
include "config.php";

$user_id = $_SESSION['user_id'];
$name = $_POST['trip_name'];

/* Insert as category */
$conn->query("
INSERT INTO categories (user_id, name, type)
VALUES ($user_id, '$name', 'trip')
");

header("Location: dashboard.php");
?>