<?php
include "config/database.php";

$query = mysqli_query($conn,"

SELECT
periode,
COUNT(*) total_job,
SUM(price) revenue
FROM service_jobs
GROUP BY periode

");

while($row = mysqli_fetch_assoc($query)){

echo "<p>";
echo $row['periode']." - Job : ".$row['total_job']." - Revenue : Rp ".number_format($row['revenue']);
echo "</p>";

}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<canvas id="chart"></canvas>