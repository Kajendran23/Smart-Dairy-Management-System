<?php
include 'db.php';
$sale_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$query = mysqli_query($conn, "SELECT * FROM sales WHERE s_id = '$sale_id'");
$sale = mysqli_fetch_assoc($query);

if (!$sale) {
    die("<div style='text-align:center; margin-top:50px;'><h2>Invoice Not Found</h2><a href='sales.php'>Go Back</a></div>");
}

// DECODE THE PURCHASED ITEMS
$items = json_decode($sale['items_json'], true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?php echo $sale_id; ?></title>
    <style>
        body { background: #f5f5f5; font-family: 'Courier New', monospace; padding: 20px; color: #333; }
        .receipt-card { background: #fff; width: 320px; margin: auto; padding: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 4px; }
        .text-center { text-align: center; }
        .brand-name { font-size: 24px; font-weight: bold; margin: 0; color: #2c3e50; }
        .divider { border-top: 1px dashed #bbb; margin: 12px 0; }
        .info-table, .item-table { width: 100%; font-size: 13px; border-collapse: collapse; }
        .item-table th { border-bottom: 1px solid #333; padding: 8px 0; text-align: left; }
        .item-table td { padding: 6px 0; border-bottom: 1px solid #eee; }
        .total-section { background: #f9f9f9; padding: 10px; margin-top: 10px; border-radius: 4px; }
        .qr-placeholder { margin: 15px 0; font-size: 10px; color: #888; }
        @media print { body { background: none; padding: 0; } .receipt-card { box-shadow: none; border: none; width: 100%; } .no-print { display: none; } }
    </style>
</head>
<body>

<div class="receipt-card">
    <div class="text-center">
        <p class="brand-name">DAIRY PRO v2.0</p>
        <p style="font-size: 11px; margin: 4px 0;">Premium Milk & Milk Products<br>GSTIN: 33AAAAA0000A1Z5</p>
    </div>

    <div class="divider"></div>

    <table class="info-table">
        <tr><td><strong>Invoice:</strong> #<?php echo $sale_id; ?></td><td align="right"><strong>Shift:</strong> Morning</td></tr>
        <tr><td colspan="2"><strong>Date:</strong> <?php echo date('d-M-Y | h:i A', strtotime($sale['sale_date'])); ?></td></tr>
        <tr><td colspan="2"><strong>Customer:</strong> <?php echo htmlspecialchars($sale['customer_name']); ?></td></tr>
    </table>

    <div class="divider"></div>

    <table class="item-table">
        <thead>
            <tr>
                <th>Item Description</th>
                <th align="right">Price</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // LOOP THROUGH PURCHASED ITEMS
            if(!empty($items)) {
                foreach($items as $item) {
                    echo "<tr>
                            <td>".htmlspecialchars($item['name'])."</td>
                            <td align='right'>₹".number_format($item['price'], 2)."</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='2' class='text-center'>No items recorded</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="total-section">
        <table class="info-table">
            <tr><td>Sub-Total</td><td align="right">₹<?php echo number_format($sale['total_amount'], 2); ?></td></tr>
            <tr><td>Tax (GST 0%)</td><td align="right">₹0.00</td></tr>
            <tr style="font-size: 16px; font-weight: bold;">
                <td>NET PAYABLE</td>
                <td align="right">₹<?php echo number_format($sale['total_amount'], 2); ?></td>
            </tr>
        </table>
    </div>

    <div class="text-center qr-placeholder">
        <div style="border: 1px solid #ddd; width: 80px; height: 80px; margin: 10px auto; padding: 5px;">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=Invoice:<?php echo $sale_id; ?>-Total:<?php echo $sale['total_amount']; ?>" alt="QR Code">
        </div>
        <p>Scan to verify original bill</p>
    </div>

    <div class="divider"></div>
    <p class="text-center" style="font-size: 11px; margin: 0;">
        Thank you for choosing Dairy Pro!<br>
        <strong>Kajendran N | B.Sc. CS Final Year</strong>
    </p>
    
    <div class="text-center no-print" style="margin-top: 20px;">
        <button onclick="window.print()" style="padding: 8px 16px; cursor: pointer; background: #27ae60; color: white; border: none; border-radius: 4px;">Print Bill</button>
        <button onclick="window.location='sales.php'" style="padding: 8px 16px; cursor: pointer; background: #7f8c8d; color: white; border: none; border-radius: 4px;">Back</button>
    </div>
</div>

</body>
</html>