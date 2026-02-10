<?php
require "db.php";

$sql = "SELECT TIMESTAMPDIFF(DAY, '2026-02-01', '2026-02-10') AS diff_days";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>TIMESTAMPDIFF()</h2>";
echo "Difference in days: " . $row['diff_days'];
?>
