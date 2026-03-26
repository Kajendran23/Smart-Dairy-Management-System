<?php
/* PROJECT: SMART DAIRY MANAGEMENT SYSTEM PRO
   PURPOSE: Milk Procurement with Quality (Fat/SNF) Calculation
*/
include 'includes/header.php';

// Logic to Save Collection
if(isset($_POST['save_collection'])) {
    $f_id = mysqli_real_escape_string($conn, $_POST['f_id']);
    $liters = mysqli_real_escape_string($conn, $_POST['liters']);
    $fat = mysqli_real_escape_string($conn, $_POST['fat']);
    $snf = mysqli_real_escape_string($conn, $_POST['snf']);
    
    // 💡 QUALITY BASED PRICING LOGIC
    // Base Price 30 + (Fat * 5) + (SNF * 2)
    $rate = 30 + ($fat * 5) + ($snf * 2);
    $total_amt = $liters * $rate;
    
    // Grading Logic
    $grade = ($fat > 4.5) ? 'A+' : (($fat > 3.5) ? 'A' : 'B');

    $sql = "INSERT INTO milk_collection (f_id, liters, fat, snf, quality_grade, total_amt) 
            VALUES ('$f_id', '$liters', '$fat', '$snf', '$grade', '$total_amt')";
    
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Collection Recorded! Grade: $grade | Total: ₹$total_amt'); window.location='collection.php';</script>";
    }
}
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h2 class="text-success"><i class="fas fa-hand-holding-water"></i> Daily Milk Procurement</h2>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-primary text-white fw-bold">New Entry</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Select Farmer</label>
                            <select name="f_id" class="form-select" required>
                                <option value="">-- Choose Farmer --</option>
                                <?php
                                $farmers = mysqli_query($conn, "SELECT f_id, f_name FROM farmers");
                                while($f = mysqli_fetch_assoc($farmers)) {
                                    echo "<option value='".$f['f_id']."'>".$f['f_name']." (F-".$f['f_id'].")</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Quantity (Liters)</label>
                            <input type="number" step="0.01" name="liters" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fat %</label>
                                <input type="number" step="0.1" name="fat" class="form-control" placeholder="e.g. 4.2" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">SNF %</label>
                                <input type="number" step="0.1" name="snf" class="form-control" placeholder="e.g. 8.5" required>
                            </div>
                        </div>
                        <button type="submit" name="save_collection" class="btn btn-primary w-100 shadow-sm">
                            <i class="fas fa-save"></i> Save & Calculate
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold d-flex justify-content-between">
                    <span>Recent Procurement Logs</span>
                    <a href="all_collections.php" class="small text-decoration-none">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Farmer</th>
                                    <th>Liters</th>
                                    <th>Fat/SNF</th>
                                    <th>Grade</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT c.*, f.f_name FROM milk_collection c 
                                          JOIN farmers f ON c.f_id = f.f_id 
                                          ORDER BY c_id DESC LIMIT 10";
                                $res = mysqli_query($conn, $query);
                                while($row = mysqli_fetch_assoc($res)) {
                                    echo "<tr>
                                            <td>".date('d M, h:i A', strtotime($row['c_date']))."</td>
                                            <td>".$row['f_name']."</td>
                                            <td><strong>".$row['liters']." L</strong></td>
                                            <td>".$row['fat']."% / ".$row['snf']."%</td>
                                            <td><span class='badge bg-success'>".$row['quality_grade']."</span></td>
                                            <td class='fw-bold text-success'>₹".number_format($row['total_amt'], 2)."</td>
                                          </tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<?php include 'includes/footer.php'; ?>