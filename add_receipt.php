<?php
include "config.php";

$user_id = $_SESSION['user_id'];

if(isset($_FILES['receipt'])){

    $file = $_FILES['receipt'];
//     $allowed = ['image/jpeg','image/png','image/jpg'];

// if(!in_array($file['type'], $allowed)){
//     die("Only JPG/PNG allowed");
// }

    $filename = time() . "_" . $file['name'];
    $target = "uploads/" . $filename;

    /* Move file */
    if(move_uploaded_file($file['tmp_name'], $target)){

        /* Save path in DB */
        $conn->query("
        INSERT INTO receipts (user_id, file_path)
        VALUES ($user_id, '$target')
        ");

        echo "<script>
        alert('Receipt uploaded successfully');
        window.location='dashboard.php';
        </script>";

    } else {
        echo "Upload failed";
    }
}
?>
