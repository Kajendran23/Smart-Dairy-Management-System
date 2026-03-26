<?php
/* PROJECT: SMART DAIRY MANAGEMENT SYSTEM PRO
   PURPOSE: Profile Management, Password Security & Personalization
*/
include 'includes/header.php';

$u_id = $_SESSION['u_id'];
$message = "";

// 1. Logic to Update Profile Info
if(isset($_POST['update_profile'])) {
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $lang = mysqli_real_escape_string($conn, $_POST['language']);
    
    $sql = "UPDATE users SET full_name = '$name', language = '$lang' WHERE u_id = '$u_id'";
    if(mysqli_query($conn, $sql)) {
        $_SESSION['full_name'] = $name; // Update session immediately
        $message = "<div class='alert alert-success'>Profile updated successfully!</div>";
    }
}

// 2. Logic to Change Password
if(isset($_POST['change_password'])) {
    $new_pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $sql = "UPDATE users SET password = '$new_pass' WHERE u_id = '$u_id'";
    if(mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-warning'>Password changed! Please keep it secure.</div>";
    }
}

// Fetch current user data
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE u_id = '$u_id'"));
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h2 class="text-success"><i class="fas fa-user-shield"></i> Admin Profile Settings</h2>
    </div>

    <?php echo $message; ?>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white fw-bold">Personal Information</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3 text-center">
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['full_name']); ?>&background=1a5c37&color=fff&size=100" class="rounded-circle shadow-sm mb-3">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Username (Immutable)</label>
                            <input type="text" class="form-control bg-light" value="<?php echo $user['username']; ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Full Display Name</label>
                            <input type="text" name="full_name" class="form-control" value="<?php echo $user['full_name']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Preferred Language</label>
                            <select name="language" class="form-select">
                                <option value="English" <?php if($user['language'] == 'English') echo 'selected'; ?>>English</option>
                                <option value="Tamil" <?php if($user['language'] == 'Tamil') echo 'selected'; ?>>Tamil (Multilingual)</option>
                            </select>
                        </div>
                        <button type="submit" name="update_profile" class="btn btn-success w-100">Update Profile</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold">Security & Password</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Enter new password" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" placeholder="Repeat new password" required>
                        </div>
                        <div class="alert alert-info small">
                            <i class="fas fa-info-circle"></i> Use a combination of letters and numbers to protect your dairy records.
                        </div>
                        <button type="submit" name="change_password" class="btn btn-dark w-100">Change Password</button>
                    </form>
                </div>
            </div>
            
            <div class="card mt-4 shadow-sm border-0 bg-success text-white">
                <div class="card-body">
                    <h6><i class="fas fa-id-badge"></i> Your Role: <?php echo $_SESSION['role']; ?></h6>
                    <small>System Version: 2.0 Professional (2026 Edition)</small>
                </div>
            </div>
        </div>
    </div>
</div>



<?php include 'includes/footer.php'; ?>