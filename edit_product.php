<?php
include 'includes/header.php';

if (isset($_GET['id'])) {
    $p_id = mysqli_real_escape_string($conn, $_GET['id']);
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE p_id = '$p_id'"));
}

if (isset($_POST['update_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['p_name']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $sql = "UPDATE products SET p_name='$name', price='$price', stock='$stock' WHERE p_id='$p_id'";
    if (mysqli_query($conn, $sql)) {
        echo "<script>window.location='products.php?msg=updated';</script>";
    }
}
?>

<div class="container-fluid py-4">
    <div class="card shadow-sm border-0 max-width-500 mx-auto">
        <div class="card-header bg-primary text-white">Update Product Info</div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="p_name" class="form-control" value="<?php echo $data['p_name']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Price (₹)</label>
                    <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $data['price']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Current Stock</label>
                    <input type="number" name="stock" class="form-control" value="<?php echo $data['stock']; ?>" required>
                </div>
                <button type="submit" name="update_product" class="btn btn-primary w-100">Save Changes</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>