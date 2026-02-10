<?php
require "db.php";

$sql = "SELECT DATEDIFF('2026-02-10', '2026-02-01') AS days_difference";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>DATEDIFF()</h2>";
echo "Days difference: " . $row['days_difference'];
?>
