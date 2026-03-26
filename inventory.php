<?php
/* PROJECT: SMART DAIRY MANAGEMENT SYSTEM PRO
   PURPOSE: Inventory Tracking, Category Management & Low Stock Alerts
*/
include 'includes/header.php';

// Logic to Update Stock Manually (Procurement)
if(isset($_POST['update_stock'])) {
    $p_id = mysqli_real_escape_string($conn, $_POST['p_id']);
    $qty = mysqli_real_escape_string($conn, $_POST['qty']);
    
    $sql = "UPDATE products SET stock = stock + $qty WHERE p_id = '$p_id'";
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Stock Updated Successfully!'); window.location='inventory.php';</script>";
    }
}
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h2 class="text-success"><i class="fas fa-boxes"></i> Warehouse & Inventory</h2>
        <div class="btn-group">
            <a href="products.php" class="btn btn-outline-success border-2 fw-bold">Manage Products</a>
            <button class="btn btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#stockInModal">
                <i class="fas fa-download"></i> Stock In (Add Inventory)
            </button>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold"><i class="fas fa-list text-success"></i> Current Stock Status</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Item Code</th>
                                    <th>Product Name</th>
                                    <th>Category</th>
                                    <th>Current Stock</th>
                                    <th>Safety Limit</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT p.*, c.cat_name FROM products p 
                                          LEFT JOIN categories c ON p.cat_id = c.cat_id";
                                $res = mysqli_query($conn, $query);
                                while($row = mysqli_fetch_assoc($res)) {
                                    $is_low = ($row['stock'] <= $row['low_stock_limit']);
                                    $status_class = $is_low ? 'bg-danger-subtle text-danger border-danger' : 'bg-success-subtle text-success border-success';
                                    $status_icon = $is_low ? 'fa-exclamation-triangle' : 'fa-check-circle';
                                    
                                    echo "<tr>
                                            <td><strong>P-".$row['p_id']."</strong></td>
                                            <td>".$row['p_name']."</td>
                                            <td>".$row['cat_name']."</td>
                                            <td class='fw-bold'>".$row['stock']." Units</td>
                                            <td class='text-muted'>".$row['low_stock_limit']."</td>
                                            <td>
                                                <span class='badge border $status_class px-3 py-2'>
                                                    <i class='fas $status_icon me-1'></i> ".($is_low ? 'Low Stock' : 'Stable')."
                                                </span>
                                            </td>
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

<div class="modal fade" id="stockInModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Procure Stock (Stock In)</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Select Product</label>
                        <select name="p_id" class="form-select" required>
                            <option value="">-- Choose Item --</option>
                            <?php
                            $prods = mysqli_query($conn, "SELECT p_id, p_name FROM products");
                            while($p = mysqli_fetch_assoc($prods)) {
                                echo "<option value='".$p['p_id']."'>".$p['p_name']."</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantity to Add</label>
                        <input type="number" name="qty" class="form-control" placeholder="Enter amount received" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="update_stock" class="btn btn-success">Update Inventory</button>
                </div>
            </form>
        </div>
    </div>
</div>



<?php include 'includes/footer.php'; ?>