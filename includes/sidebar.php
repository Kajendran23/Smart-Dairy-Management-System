<?php
/* PROJECT: SMART DAIRY MANAGEMENT SYSTEM PRO
   PURPOSE: Dynamic Sidebar with Role-Based Visibility
*/
// The active page detection helps highlight the current menu item
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar d-none d-md-block shadow-sm">
    <div class="p-4 text-center border-bottom mb-3">
        <h3 class="text-success fw-bold m-0"><i class="fas fa-cow"></i> DairyPro</h3>
        <small class="text-muted text-uppercase" style="letter-spacing: 1px;">Management v2.0</small>
    </div>
    
    <nav class="nav flex-column px-3">
        <a class="nav-link mb-2 <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php">
            <i class="fas fa-chart-pie me-3"></i> Dashboard
        </a>
        
        <a class="nav-link mb-2 <?php echo ($current_page == 'farmers.php') ? 'active' : ''; ?>" href="farmers.php">
            <i class="fas fa-user-friends me-3"></i> Farmers & Herd
        </a>
        
        <a class="nav-link mb-2 <?php echo ($current_page == 'collection.php') ? 'active' : ''; ?>" href="collection.php">
            <i class="fas fa-vial me-3"></i> Milk Collection
        </a>

        <?php if($_SESSION['role'] == 'Admin' || $_SESSION['role'] == 'Supervisor'): ?>
        <a class="nav-link mb-2 <?php echo ($current_page == 'inventory.php' || $current_page == 'products.php') ? 'active' : ''; ?>" href="inventory.php">
            <i class="fas fa-boxes me-3"></i> Inventory
        </a>
        <?php endif; ?>

        <a class="nav-link mb-2 <?php echo ($current_page == 'sales.php') ? 'active' : ''; ?>" href="sales.php">
            <i class="fas fa-cash-register me-3"></i> Smart Billing
        </a>

        <?php if($_SESSION['role'] == 'Admin'): ?>
        <a class="nav-link mb-2 <?php echo ($current_page == 'logistics.php') ? 'active' : ''; ?>" href="logistics.php">
            <i class="fas fa-shuttle-van me-3"></i> Logistics
        </a>
        <?php endif; ?>

        <?php if($_SESSION['role'] != 'Staff'): ?>
        <a class="nav-link mb-2 <?php echo ($current_page == 'reports.php') ? 'active' : ''; ?>" href="reports.php">
            <i class="fas fa-file-invoice-dollar me-3"></i> Reports
        </a>
        <?php endif; ?>

        <hr class="my-4 text-muted">

        <a class="nav-link mb-2 <?php echo ($current_page == 'profile.php') ? 'active' : ''; ?>" href="profile.php">
            <i class="fas fa-user-cog me-3"></i> My Profile
        </a>

        <a class="nav-link text-danger mb-5" href="logout.php">
            <i class="fas fa-power-off me-3"></i> Sign Out
        </a>
    </nav>
</div>