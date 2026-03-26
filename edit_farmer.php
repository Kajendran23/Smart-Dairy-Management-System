<?php
/* PROJECT: SMART DAIRY MANAGEMENT SYSTEM PRO
   PURPOSE: Edit/Update Farmer & Herd Details
*/
include 'includes/header.php';

// 1. Fetch current data based on ID
if (isset($_GET['id'])) {
    $f_id = mysqli_real_escape_string($conn, $_GET['id']);
    $query = mysqli_query($conn, "SELECT * FROM farmers WHERE f_id = '$f_id'");
    $data = mysqli_fetch_assoc($query);

    if (!$data) {
        echo "<script>alert('Farmer not found!'); window.location='farmers.php';</script>";
        exit;
    }
}

// 2. Logic to Update the Record
if (isset($_POST['update_farmer'])) {
    $name = mysqli_real_escape_string($conn, $_POST['f_name']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $animal_type = mysqli_real_escape_string($conn, $_POST['animal_type']);
    $count = mysqli_real_escape_string($conn, $_POST['animal_count']);

    $update_sql = "UPDATE farmers SET 
                   f_name = '$name', 
                   contact = '$contact', 
                   animal_type = '$animal_type', 
                   animal_count = '$count' 
                   WHERE f_id = '$f_id'";

    if (mysqli_query($conn, $update_sql)) {
        echo "<script>window.location='farmers.php?msg=updated';</script>";
    } else {
        echo "<div class='alert alert-danger'>Update failed: " . mysqli_error($conn) . "</div>";
    }
}
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-success"><i class="fas fa-edit"></i> Edit Farmer Details</h2>
        <a href="farmers.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Farmer Name</label>
                        <input type="text" name="f_name" class="form-control" value="<?php echo $data['f_name']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Contact Number</label>
                        <input type="text" name="contact" class="form-control" value="<?php echo $data['contact']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Animal Type</label>
                        <select name="animal_type" class="form-select" required>
                            <option value="Cow" <?php if($data['animal_type'] == 'Cow') echo 'selected'; ?>>Cow</option>
                            <option value="Buffalo" <?php if($data['animal_type'] == 'Buffalo') echo 'selected'; ?>>Buffalo</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Animal Count</label>
                        <input type="number" name="animal_count" class="form-control" value="<?php echo $data['animal_count']; ?>" required>
                    </div>
                </div>
                <hr class="my-4">
                <div class="text-end">
                    <button type="submit" name="update_farmer" class="btn btn-success px-5">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>