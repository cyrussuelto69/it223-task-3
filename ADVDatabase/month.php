<?php
require "db.php";

$sql = "SELECT MONTH(CURRENT_DATE()) AS month_today";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>MONTH()</h2>";
echo "Month today: " . $row['month_today'];
?>
