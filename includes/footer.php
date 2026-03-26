<?php
/* PROJECT: SMART DAIRY MANAGEMENT SYSTEM PRO
   PURPOSE: Global Script Inclusion & UI Closure
*/
?>
    </div> </div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>

<script>
    // Automatically close alerts after 4 seconds
    $(document).ready(function() {
        setTimeout(function() {
            $(".alert").fadeOut('slow');
        }, 4000);
    });

    // Confirmation for delete actions
    function confirmDelete(link) {
        if (confirm("Are you sure you want to delete this record? This action cannot be undone.")) {
            window.location.href = link;
        }
    }
    // Example formula: Rate = (Fat * 5) + (SNF * 3)
function updateEstimate() {
    let liters = document.getElementsByName('liters')[0].value;
    let fat = document.getElementsByName('fat')[0].value;
    let snf = document.getElementsByName('snf')[0].value;
    
    if(liters && fat && snf) {
        let ratePerLiter = (fat * 6.5) + (snf * 4.2); // Professional industry formula
        let total = liters * ratePerLiter;
        document.getElementById('live_estimate').innerHTML = "Est. Amount: ₹" + total.toFixed(2);
    }
}
</script>

<footer class="footer mt-auto py-3 bg-white border-top text-center shadow-sm">
    <div class="container">
        <span class="text-muted small">
            <strong>Smart Dairy Management System</strong> &copy; 2026 
            | Developed by <span class="text-success fw-bold">Kajendran N</span> 
            | <span class="badge bg-light text-dark border">B.Sc CS Final Year</span>
        </span>
    </div>
    <div class="position-fixed bottom-0 end-0 m-4">
    <div class="dropdown">
        <button class="btn btn-success btn-lg rounded-circle shadow-lg p-3" data-bs-toggle="dropdown">
            <i class="fas fa-plus fa-lg"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2 mb-2">
            <li><a class="dropdown-item rounded-3 py-2" href="collection.php"><i class="fas fa-vial me-2 text-primary"></i> New Collection</a></li>
            <li><a class="dropdown-item rounded-3 py-2" href="sales.php"><i class="fas fa-cash-register me-2 text-success"></i> New Sale</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item rounded-3 py-2" href="farmers.php"><i class="fas fa-user-plus me-2 text-info"></i> Register Farmer</a></li>
        </ul>
    </div>
</div>
</footer>

</body>
</html>