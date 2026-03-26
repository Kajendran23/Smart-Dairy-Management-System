<?php
/* PROJECT: SMART DAIRY MANAGEMENT SYSTEM PRO
   PURPOSE: Secure Entry & Role-Based Redirection
*/
session_start();
include 'db.php';

// Redirect if already logged in
if (isset($_SESSION['u_id'])) {
    header("Location: index.php");
    exit();
}

$error = "";

if (isset($_POST['login'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    // Query to check user and their specific role
    $query = "SELECT * FROM users WHERE username = '$user'";
    $result = mysqli_query($conn, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        // Verifying the hashed password
        if (password_verify($pass, $row['password'])) {
            $_SESSION['u_id'] = $row['u_id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role']; // Admin, Staff, or Supervisor
            $_SESSION['full_name'] = $row['full_name'];
            
            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid password! Please try again.";
        }
    } else {
        $error = "Username not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | DairyPro Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background: linear-gradient(135deg, #1a5c37, #2d8a56);
            height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }
        .btn-success { background: #1a5c37; border: none; }
        .btn-success:hover { background: #14462a; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card login-card p-4">
                <div class="text-center mb-4">
                    <h2 class="text-success fw-bold"><i class="fas fa-cow"></i> DairyPro</h2>
                    <p class="text-muted">Smart Dairy Management System</p>
                </div>

                <?php if($error): ?>
                    <div class="alert alert-danger py-2 small"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="fas fa-user text-muted"></i></span>
                            <input type="text" name="username" class="form-control bg-light border-0" placeholder="admin" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="fas fa-lock text-muted"></i></span>
                            <input type="password" name="password" class="form-control bg-light border-0" placeholder="••••••••" required>
                        </div>
                    </div>
                    <button type="submit" name="login" class="btn btn-success w-100 py-2 fw-bold shadow-sm">LOGIN <i class="fas fa-sign-in-alt ms-1"></i></button>
                </form>
                
                <div class="text-center mt-4">
                    <a href="forgot_password.php" class="text-decoration-none small text-muted">Forgot Password?</a>
                </div>
            </div>
            <p class="text-center text-white-50 mt-4 small">© 2026 DairyPro v2.0 | Kajendran N</p>
        </div>
    </div>
</div>

</body>
</html>