<?php
/* PROJECT: SMART DAIRY MANAGEMENT SYSTEM PRO
   PURPOSE: Session Security & Role-Based Access Control
*/

// Start the session to track the user
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if the user is NOT logged in
if (!isset($_SESSION['u_id'])) {
    // If no session exists, kick them back to the login page
    header("Location: login.php");
    exit();
}

/** * OPTIONAL: Role-Based Restriction 
 * You can call this function on specific pages to restrict access 
 * Example: checkRole('Admin');
 */
function checkRole($requiredRole) {
    if ($_SESSION['role'] !== $requiredRole) {
        echo "<div style='background:#f8d7da; color:#721c24; padding:20px; text-align:center;'>
                <h3>⛔ Access Denied</h3>
                <p>You do not have permission to view this section.</p>
                <a href='index.php'>Return to Dashboard</a>
              </div>";
        exit();
    }
}
?>