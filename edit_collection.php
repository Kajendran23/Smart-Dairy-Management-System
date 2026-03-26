<?php
/* PROJECT: SMART DAIRY MANAGEMENT SYSTEM PRO
   PURPOSE: Edit Milk Procurement Records & Recalculate Totals
*/
include 'includes/header.php';

if (isset($_GET['id'])) {
    $c_id = mysqli_real_escape_string($conn, $_GET['id']);
    $query = mysqli_query($conn, "SELECT c.*, f.f_name FROM milk_collection c JOIN farmers f ON c.f_id = f.f_id WHERE c_id = '$c_id'");
    $data = mysqli_fetch_assoc($query);
}

if (isset($_POST['update_collection'])) {
    $liters = $_POST['liters'];
    $fat = $_POST['fat'];
    $snf = $_POST['snf'];
    
    // 🧮 SMART LOGIC: Auto-calculate Grade & Price
    $rate = ($fat * 6.5) + ($snf * 4.2); 
    $total_amt = $liters * $rate;
    $grade = ($fat > 4.5 && $snf > 8.5) ? 'A+' : (($fat > 3.5) ? 'A' : 'B');

    $sql = "UPDATE milk_collection SET 
            liters='$liters', fat='$fat', snf='$snf', 
            quality_grade='$grade', total_amt='$total_amt' 
            WHERE c_id='$c_id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>window.location='collection.php?msg=updated';</script>";
    }
}
?>

<div class="container-fluid py-4">
    <div class="card shadow-sm border-0 max-width-600 mx-auto">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-edit"></i> Edit Collection: <?php echo $data['f_name']; ?></h5>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Quantity (Liters)</label>
                    <input type="number" step="0.01" name="liters" class="form-control" value="<?php echo $data['liters']; ?>" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fat %</label>
                        <input type="number" step="0.1" name="fat" class="form-control" value="<?php echo $data['fat']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">SNF %</label>
                        <input type="number" step="0.1" name="snf" class="form-control" value="<?php echo $data['snf']; ?>" required>
                    </div>
                </div>
                <div class="alert alert-info py-2 small">
                    <i class="fas fa-info-circle"></i> System will automatically update the Grade and Total Amount upon saving.
                </div>
                <button type="submit" name="update_collection" class="btn btn-primary w-100">Save Changes</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>