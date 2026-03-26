<?php 
include 'includes/header.php'; // Ensures $conn is ready
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h2 class="text-success"><i class="fas fa-chart-line"></i> Operational Overview</h2>
        <span class="badge bg-light text-dark border">Today: <?php echo date('d M Y'); ?></span>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card p-4 shadow-sm border-0">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted small">TOTAL FARMERS</h6>
                        <h2 class="fw-bold"><?php 
                            $res = mysqli_query($conn, "SELECT * FROM farmers");
                            echo ($res) ? mysqli_num_rows($res) : "0"; 
                        ?></h2>
                    </div>
                    <i class="fas fa-users fa-2x text-success opacity-25"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 shadow-sm border-0">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted small">MILK COLLECTED (L)</h6>
                        <h2 class="fw-bold"><?php 
                            $m_res = mysqli_query($conn, "SELECT SUM(liters) as total FROM milk_collection WHERE DATE(c_date) = CURDATE()");
                            $m_data = ($m_res) ? mysqli_fetch_assoc($m_res) : null;
                            echo ($m_data && $m_data['total']) ? number_format($m_data['total'], 1) : "0.0"; 
                        ?> L</h2>
                    </div>
                    <i class="fas fa-tint fa-2x text-primary opacity-25"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 shadow-sm border-0">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted small">ACTIVE LOGISTICS</h6>
                        <h2 class="fw-bold"><?php 
                            $l_res = mysqli_query($conn, "SELECT * FROM logistics WHERE status='In Transit'");
                            echo ($l_res) ? mysqli_num_rows($l_res) : "0"; 
                        ?></h2>
                    </div>
                    <i class="fas fa-truck fa-2x text-warning opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="mt-3">
    <div class="d-flex justify-content-between small mb-1">
        <span>Target: 500L</span>
        <span><?php echo round(($m_data['total'] / 500) * 100); ?>%</span>
    </div>
    <div class="progress" style="height: 6px;">
        <div class="progress-bar bg-primary" style="width: <?php echo ($m_data['total'] / 500) * 100; ?>%"></div>
    </div>
</div>
        <div class="card shadow-sm border-0 p-4 mt-4">
    <h6 class="fw-bold mb-3">Quality Breakdown</h6>
    <div class="row align-items-center">
        <div class="col-md-6">
            <canvas id="qualityPieChart"></canvas>
        </div>
        <div class="col-md-6">
            <ul class="list-group list-group-flush small">
                <li class="list-group-item d-flex justify-content-between">A+ Premium <span class="badge bg-success">120L</span></li>
                <li class="list-group-item d-flex justify-content-between">A Grade <span class="badge bg-info">250L</span></li>
                <li class="list-group-item d-flex justify-content-between">B Grade <span class="badge bg-warning text-dark">80L</span></li>
            </ul>
        </div>
    </div>
</div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>