<?php
/* PROJECT: SMART DAIRY MANAGEMENT SYSTEM PRO
   PURPOSE: Farmer Registration & Herd Management
*/
include 'includes/header.php';

// Logic to Save/Add Farmer
if(isset($_POST['add_farmer'])) {
    $name = mysqli_real_escape_string($conn, $_POST['f_name']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $a_type = mysqli_real_escape_string($conn, $_POST['animal_type']);
    $a_count = mysqli_real_escape_string($conn, $_POST['animal_count']);
    $bank = mysqli_real_escape_string($conn, $_POST['bank_details']);

    $sql = "INSERT INTO farmers (f_name, contact, address, animal_type, animal_count, bank_details) 
            VALUES ('$name', '$contact', '$address', '$a_type', '$a_count', '$bank')";
    
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Farmer Registered Successfully!'); window.location='farmers.php';</script>";
    }
}
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h2 class="text-success"><i class="fas fa-users"></i> Farmer & Herd Management</h2>
        <button class="btn btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#addFarmerModal">
            <i class="fas fa-plus"></i> Register New Farmer
        </button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>ID</th>
                            <th>Farmer Name</th>
                            <th>Contact</th>
                            <th>Herd Details</th>
                            <th>Bank Details</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
<?php
$res = mysqli_query($conn, "SELECT * FROM farmers ORDER BY f_id DESC");
while($row = mysqli_fetch_assoc($res)) {
?>
    <tr>
        <td><strong>F-<?php echo $row['f_id']; ?></strong></td>
        <td>
            <?php echo $row['f_name']; ?><br>
            <small class="text-muted"><?php echo $row['address']; ?></small>
        </td>
        <td><?php echo $row['contact']; ?></td>
        <td>
            <span class="badge bg-info text-dark">
                <?php echo $row['animal_count'] . " " . $row['animal_type']; ?>s
            </span>
        </td>
        <td class="small text-muted"><?php echo $row['bank_details']; ?></td>
        <td class="text-center">
            <a href="edit_farmer.php?id=<?php echo $row['f_id']; ?>" class="btn btn-sm btn-outline-primary shadow-sm me-1">
                <i class="fas fa-edit"></i>
            </a>
            <a href="delete_farmer.php?id=<?php echo $row['f_id']; ?>" 
               class="btn btn-sm btn-outline-danger shadow-sm" 
               onclick="return confirm('Are you sure you want to delete this farmer?');">
                <i class="fas fa-trash"></i>
            </a>
        </td>
    </tr>
<?php 
} // End while loop
?>
                        
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addFarmerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">New Farmer Registration</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-toggle="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="f_name" class="form-control" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col">
                            <label class="form-label">Contact No</label>
                            <input type="text" name="contact" class="form-control" required>
                        </div>
                        <div class="col">
                            <label class="form-label">Animal Type</label>
                            <select name="animal_type" class="form-select">
                                <option value="Cow">Cow</option>
                                <option value="Buffalo">Buffalo</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Number of Animals</label>
                        <input type="number" name="animal_count" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bank Details (A/C No, IFSC)</label>
                        <input type="text" name="bank_details" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="add_farmer" class="btn btn-success">Save Farmer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>