<?php
include "config/database.php";

$total_job = mysqli_query($conn,"SELECT COUNT(*) as total FROM service_jobs");
$data_job = mysqli_fetch_assoc($total_job);

$total_revenue = mysqli_query($conn,"SELECT SUM(price) as revenue FROM service_jobs");
$data_rev = mysqli_fetch_assoc($total_revenue);
?>

<h2>ERP Dashboard</h2>

<p>Total Service Job : <?php echo $data_job['total']; ?></p>

<p>Total Revenue : Rp <?php echo number_format($data_rev['revenue']); ?></p>

<a href="service.php">Service Jobs</a>
<a href="product_support.php">Product Support</a>
<a href="report.php">Report</a>