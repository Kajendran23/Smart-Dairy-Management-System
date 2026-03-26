<?php
include 'db.php';
include 'auth.php';

if(isset($_GET['id'])) {
    $f_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Perform deletion
    $query = "DELETE FROM farmers WHERE f_id = '$f_id'";
    if(mysqli_query($conn, $query)) {
        header("Location: farmers.php?msg=deleted");
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}
?>