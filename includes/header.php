<?php
// 1. MUST start the session first
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Include required files
include 'db.php';     // Connects to DB
include 'auth.php';   // Protects page security

/* PROJECT: SMART DAIRY MANAGEMENT SYSTEM PRO
   PURPOSE: Global UI Wrapper, Sidebar Navigation & Security
*/

// 3. Fetch user data for the profile picture and name
if (isset($_SESSION['user_id'])) {
    $u_id = $_SESSION['user_id'];
    $user_res = mysqli_query($conn, "SELECT * FROM users WHERE user_id = '$u_id'");
    
    // Check if query was successful to avoid "mysqli_result" errors
    if ($user_res) {
        $user = mysqli_fetch_assoc($user_res);
        $profile_pic = !empty($user['profile_pic']) ? $user['profile_pic'] : 'default_user.png';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DairyPro | <?php echo $_SESSION['full_name']; ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        :root { --sidebar-width: 260px; }
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        
        /* High-Graphics Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            background: #fff;
            border-right: 1px solid #eef0f2;
            z-index: 1000;
        }
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
            min-height: 100vh;
        }
        .nav-link {
            color: #555;
            padding: 12px 20px;
            border-radius: 10px;
            margin: 5px 15px;
            transition: 0.3s;
        }
        .nav-link:hover, .nav-link.active {
            background: #1a5c37;
            color: #fff !important;
            box-shadow: 0 4px 10px rgba(26, 92, 55, 0.2);
        }
        .navbar-top {
            background: #fff;
            border-bottom: 1px solid #eef0f2;
            padding: 15px 30px;
        }
    </style>
</head>
<body>

<div class="d-flex">
    <div class="sidebar d-none d-md-block shadow-sm">
        <div class="p-4 text-center border-bottom mb-3">
            <h3 class="text-success fw-bold m-0"><i class="fas fa-cow"></i> DairyPro</h3>
            <small class="text-muted">v2.0 Professional</small>
        </div>
        
        <nav class="nav flex-column">
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>" href="index.php">
                <i class="fas fa-th-large me-2"></i> Dashboard
            </a>
            
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'farmers.php') ? 'active' : ''; ?>" href="farmers.php">
                <i class="fas fa-users me-2"></i> Manage Farmers
            </a>
            
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'collection.php') ? 'active' : ''; ?>" href="collection.php">
                <i class="fas fa-fill-drip me-2"></i> Milk Collection
            </a>
            
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'products.php') ? 'active' : ''; ?>" href="products.php">
                <i class="fas fa-boxes me-2"></i> Inventory
            </a>
            
            <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'sales.php') ? 'active' : ''; ?>" href="sales.php">
                <i class="fas fa-shopping-cart me-2"></i> Smart Billing
            </a>

            <?php if($_SESSION['role'] != 'Staff'): ?>
            <a class="nav-link" href="logistics.php">
                <i class="fas fa-truck me-2"></i> Logistics
            </a>
            <?php endif; ?>

            <div class="mt-5 pt-5 px-3">
                <a class="nav-link text-danger border border-danger-subtle" href="logout.php">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
            </div>
        </nav>
    </div>

    <div class="main-content flex-grow-1">
        <header class="navbar-top d-flex justify-content-between align-items-center mb-4 rounded shadow-sm">
            <div class="search-bar d-none d-lg-block">
                <span class="text-muted"><i class="fas fa-clock"></i> Last Login: <?php echo date('h:i A'); ?></span>
            </div>
            <div class="user-info d-flex align-items-center">
                <span class="me-3 fw-bold text-dark"><?php echo $_SESSION['full_name']; ?> </span>
                <span class="badge bg-success-subtle text-success border border-success-subtle"><?php echo $_SESSION['role']; ?></span>
                <div class="ms-3 rounded-circle bg-light border p-2">
                    <i class="fas fa-user-tie text-success"></i>
                </div>
            </div>
            <div class="me-4 text-end d-none d-lg-block">
    <div class="small fw-bold text-success">
        <?php 
            $hour = date('H');
            if ($hour < 12) echo "Good Morning, Kajendran!";
            elseif ($hour < 17) echo "Good Afternoon, Kajendran!";
            else echo "Good Evening, Kajendran!";
        ?>
    </div>
    <div class="text-muted small" style="font-size: 0.7rem;">
        Shift: <span class="badge bg-primary"><?php echo ($hour < 15) ? 'Morning Collection' : 'Evening Sales'; ?></span>
    </div>
</div>
        </header>