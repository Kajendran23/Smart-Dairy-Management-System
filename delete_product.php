<?php
include 'db.php';
include 'auth.php';

if(isset($_GET['id'])) {
    $p_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    $query = "DELETE FROM products WHERE p_id = '$p_id'";
    if(mysqli_query($conn, $query)) {
        header("Location: products.php?msg=deleted");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>