<?php
/* PROJECT: SMART DAIRY MANAGEMENT SYSTEM PRO
   PURPOSE: Complete Milk Procurement History
*/
include 'includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-success"><i class="fas fa-history"></i> Full Procurement History</h2>
        <a href="collection.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> New Entry</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Date & Time</th>
                            <th>Farmer Name</th>
                            <th>Liters</th>
                            <th>Fat/SNF %</th>
                            <th>Grade</th>
                            <th>Total Amount</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetching all records without LIMIT
                        $sql = "SELECT c.*, f.f_name FROM milk_collection c 
                                JOIN farmers f ON c.f_id = f.f_id 
                                ORDER BY c.c_date DESC";
                        $res = mysqli_query($conn, $sql);

                        if(mysqli_num_rows($res) > 0) {
                            while($row = mysqli_fetch_assoc($res)) {
                                $gradeClass = ($row['quality_grade'] == 'A+') ? 'bg-success' : 'bg-warning';
                                echo "<tr>
                                    <td>".date('d M, h:i A', strtotime($row['c_date']))."</td>
                                    <td><strong>{$row['f_name']}</strong></td>
                                    <td>{$row['liters']} L</td>
                                    <td>{$row['fat']}% / {$row['snf']}%</td>
                                    <td><span class='badge $gradeClass'>{$row['quality_grade']}</span></td>
                                    <td class='text-success fw-bold'>₹".number_format($row['total_amt'], 2)."</td>
                                    <td class='text-center'>
                                        <a href='edit_collection.php?id={$row['c_id']}' class='btn btn-sm btn-outline-primary'><i class='fas fa-edit'></i></a>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' class='text-center py-4'>No records found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>