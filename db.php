<?php
/* PROJECT: SMART DAIRY MANAGEMENT SYSTEM PRO
   PURPOSE: Central Database Connection & Security Configuration
*/

$host = "localhost";
$user = "root";
$pass = "";
$db_name = "smart_dairy_pro";

// Establishing connection using mysqli
$conn = mysqli_connect($host, $user, $pass, $db_name);

// Check if the connection was successful
if (!$conn) {
    // High Graphics Error handling for a professional look
    die("<div style='color:white; background:red; padding:20px; font-family:sans-serif; border-radius:10px;'>
            <strong>🚨 Database Connection Failed!</strong><br>
            Please ensure XAMPP MySQL is started and the database 'smart_dairy_pro' exists in phpMyAdmin.<br>
            <em>Error: " . mysqli_connect_error() . "</em>
         </div>");
}

// Setting the character set to utf8 for Multilingual (Tamil) support
mysqli_set_charset($conn, "utf8");

// Set the default timezone for accurate Sales and Collection reports
date_default_timezone_set('Asia/Kolkata');
?>