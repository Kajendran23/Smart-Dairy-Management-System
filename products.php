<?php
/* PROJECT: SMART DAIRY MANAGEMENT SYSTEM PRO
   PURPOSE: Product Inventory, Category Linkage, and Stock Tracking
*/
include 'includes/header.php';

// 1. Logic to Add Product
if(isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['p_name']);
    $cat = mysqli_real_escape_string($conn, $_POST['cat_id']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $stock = mysqli_real_escape_string($conn, $_POST['stock']);
    $limit = mysqli_real_escape_string($conn, $_POST['low_stock_limit']);

    $sql = "INSERT INTO products (p_name, cat_id, price, stock, low_stock_limit) 
            VALUES ('$name', '$cat', '$price', '$stock', '$limit')";
    
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Product Added to Inventory!'); window.location='products.php';</script>";
    }
}
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h2 class="text-success"><i class="fas fa-box-open"></i> Inventory Management</h2>
        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addProductModal">
            <i class="fas fa-plus-circle"></i> Add New Product
        </button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>ID</th>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Current Stock</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Joining with categories table to show the name instead of ID
                        $query = "SELECT p.*, c.cat_name FROM products p 
                                  LEFT JOIN categories c ON p.cat_id = c.cat_id 
                                  ORDER BY p.p_id DESC";
                        $res = mysqli_query($conn, $query);
                        while($row = mysqli_fetch_assoc($res)) {
                            $stock_status = ($row['stock'] <= $row['low_stock_limit']) 
                                ? '<span class="badge bg-danger">Low Stock</span>' 
                                : '<span class="badge bg-success">In Stock</span>';
                            
                            echo "<tr>
            <td><strong>P-".$row['p_id']."</strong></td>
            <td>".$row['p_name']."</td>
            <td><span class='text-muted'>".($row['cat_name'] ?? 'Uncategorized')."</span></td>
            <td class='fw-bold'>₹".number_format($row['price'], 2)."</td>
            <td>".$row['stock']." units</td>
            <td>".$stock_status."</td>
            <td class='text-center'>
                <a href='edit_product.php?id=".$row['p_id']."' class='btn btn-sm btn-outline-secondary shadow-sm'>
                    <i class='fas fa-edit'></i>
                </a>
                <a href='delete_product.php?id=".$row['p_id']."' class='btn btn-sm btn-outline-danger shadow-sm' onclick=\"return confirm('Delete this product?')\">
                    <i class='fas fa-trash'></i>
                </a>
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

<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">New Product Entry</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="p_name" class="form-control" placeholder="e.g. Pure Ghee 500ml" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="cat_id" class="form-select" required>
                            <option value="">-- Select Category --</option>
                            <?php
                            $cats = mysqli_query($conn, "SELECT * FROM categories WHERE status='Active'");
                            while($c = mysqli_fetch_assoc($cats)) {
                                echo "<option value='".$c['cat_id']."'>".$c['cat_name']."</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Selling Price (₹)</label>
                            <input type="number" step="0.01" name="price" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Initial Stock</label>
                            <input type="number" name="stock" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Low Stock Warning Limit</label>
                        <input type="number" name="low_stock_limit" class="form-control" value="10">
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_product" class="btn btn-primary">Save Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>