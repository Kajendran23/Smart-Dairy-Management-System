<?php
/* PROJECT: SMART DAIRY MANAGEMENT SYSTEM PRO
   PURPOSE: Product Search, Point of Sale (POS), and Invoice Generation
*/
include 'includes/header.php';

// Logic to Process Sale
if(isset($_POST['complete_sale'])) {
    $customer = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $total = mysqli_real_escape_string($conn, $_POST['final_total']);
    // Capture the JSON string from the hidden input
    $items_json = mysqli_real_escape_string($conn, $_POST['items_json']); 
    
    $sql = "INSERT INTO sales (customer_name, total_amount, items_json) VALUES ('$customer', '$total', '$items_json')";
    
    if(mysqli_query($conn, $sql)) {
        $last_id = mysqli_insert_id($conn);
        echo "<script>window.location='print_invoice.php?id=$last_id';</script>";
    }
}
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h2 class="text-success"><i class="fas fa-shopping-cart"></i> Smart Billing Terminal</h2>
    </div>

    <div class="row">
        <div class="col-md-7">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <div class="input-group mb-3">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-search"></i></span>
                        <input type="text" id="productSearch" class="form-control bg-light border-0" placeholder="Search by Product Name or Category...">
                    </div>
                    
                    <div class="table-responsive" style="max-height: 400px;">
                        <table class="table table-hover align-middle">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="productTable">
                                <?php
                                $products = mysqli_query($conn, "SELECT p.*, c.cat_name FROM products p JOIN categories c ON p.cat_id = c.cat_id WHERE stock > 0");
                                while($row = mysqli_fetch_assoc($products)) {
                                    echo "<tr>
                                            <td>".$row['p_name']."<br><small class='text-muted'>".$row['cat_name']."</small></td>
                                            <td>₹".number_format($row['price'], 2)."</td>
                                            <td>".$row['stock']."</td>
                                            <td><button class='btn btn-sm btn-success px-3 rounded-pill' onclick='addToCart(".$row['p_id'].", \"".$row['p_name']."\", ".$row['price'].")'>+ Add</button></td>
                                          </tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-dark text-white fw-bold py-3">Current Invoice</div>
                <div class="card-body d-flex flex-column">
                    <form method="POST">
                        <input type="hidden" name="items_json" id="itemsJsonInput">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Customer Name</label>
                            <input type="text" name="customer_name" class="form-control" placeholder="Walk-in Customer" required>
                        </div>
                        
                        <div id="cartList" class="mb-4" style="min-height: 150px;">
                            <p class="text-center text-muted mt-4 italic">No items added to cart yet.</p>
                        </div>

                        <div class="mt-auto pt-3 border-top">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="h5">Total Payable:</span>
                                <span class="h5 text-success">₹ <span id="billTotal">0.00</span></span>
                            </div>
                            <input type="hidden" name="final_total" id="hiddenTotal" value="0">
                            <button type="submit" name="complete_sale" class="btn btn-primary w-100 py-2 fw-bold">
                                <i class="fas fa-check-circle me-1"></i> COMPLETE & PRINT
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let cart = [];
let total = 0;

function addToCart(id, name, price) {
    cart.push({id, name, price});
    updateUI();
}

function updateUI() {
    const list = document.getElementById('cartList');
    const totalDisp = document.getElementById('billTotal');
    const hiddenTotal = document.getElementById('hiddenTotal');
    document.getElementById('itemsJsonInput').value = JSON.stringify(cart);
    
    if(cart.length === 0) {
        list.innerHTML = '<p class="text-center text-muted mt-4">Cart is empty.</p>';
        return;
    }

    list.innerHTML = cart.map((item, index) => `
        <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded">
            <span>${item.name}</span>
            <div class="fw-bold">
                ₹${item.price.toFixed(2)}
                <button type="button" class="btn btn-sm text-danger ms-2" onclick="removeItem(${index})"><i class="fas fa-times"></i></button>
            </div>
        </div>
    `).join('');

    total = cart.reduce((sum, item) => sum + item.price, 0);
    totalDisp.innerText = total.toFixed(2);
    hiddenTotal.value = total;
}

function removeItem(index) {
    cart.splice(index, 1);
    updateUI();
}

// Requirement 7: Product Search Filter
document.getElementById('productSearch').addEventListener('input', function(e) {
    let filter = e.target.value.toLowerCase();
    let rows = document.querySelectorAll('#productTable tr');
    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>

<?php include 'includes/footer.php'; ?>