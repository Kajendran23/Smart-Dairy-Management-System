<?php
/* PROJECT: SMART DAIRY MANAGEMENT SYSTEM PRO
   PURPOSE: Password Recovery & Reset Logic
*/
include 'db.php'; // Direct connection to database

$message = "";

if(isset($_POST['reset_pass'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    // 1. Check if user exists
    $user_check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    
    if(mysqli_num_rows($user_check) > 0) {
        if($new_pass === $confirm_pass) {
            // 2. Hash the new password for security
            $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
            
            $update = mysqli_query($conn, "UPDATE users SET password='$hashed_pass' WHERE username='$username'");
            if($update) {
                $message = "<div class='alert alert-success'>Password reset successful! <a href='login.php'>Login now</a></div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Passwords do not match!</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>Username not found in our records.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password | DairyPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #1a5c37; display: flex; align-items: center; justify-content: center; height: 100vh; font-family: 'Poppins', sans-serif; }
        .reset-card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); width: 100%; max-width: 400px; }
    </style>
</head>
<body>

<div class="reset-card text-center">
    <h3 class="text-success fw-bold mb-3">Recovery</h3>
    <p class="text-muted small mb-4">Enter your username and a new secure password.</p>
    
    <?php echo $message; ?>

    <form method="POST">
        <div class="mb-3 text-start">
            <label class="form-label small fw-bold">Username</label>
            <input type="text" name="username" class="form-control" required placeholder="Enter admin username">
        </div>
        <div class="mb-3 text-start">
            <label class="form-label small fw-bold">New Password</label>
            <input type="password" name="new_password" class="form-control" required placeholder="At least 6 characters">
        </div>
        <div class="mb-3 text-start">
            <label class="form-label small fw-bold">Confirm Password</label>
            <input type="password" name="confirm_password" class="form-control" required>
        </div>
        <button type="submit" name="reset_pass" class="btn btn-success w-100 py-2">Reset Password</button>
        <div class="mt-3">
            <a href="login.php" class="text-decoration-none small">Back to Login</a>
        </div>
    </form>
</div>

</body>
</html>