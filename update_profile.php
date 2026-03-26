<?php
include 'db.php';
session_start();

if (isset($_POST['upload_pic'])) {
    $user_id = $_SESSION['user_id'];
    $target_dir = "assets/img/profiles/";
    
    // Rename file to prevent overwriting (UserID + Timestamp)
    $file_ext = pathinfo($_FILES["profile_image"]["name"], PATHINFO_EXTENSION);
    $new_name = "user_" . $user_id . "_" . time() . "." . $file_ext;
    $target_file = $target_dir . $new_name;

    // Move file to the profiles folder
    if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
        // Update database with the new filename
        mysqli_query($conn, "UPDATE users SET profile_pic = '$new_name' WHERE user_id = '$user_id'");
        echo "<script>alert('Profile Picture Updated!'); window.location='index.php';</script>";
    }
}
?>