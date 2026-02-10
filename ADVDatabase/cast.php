<?php
require "db.php";

$sql = "SELECT CAST('2026-02-05' AS DATE) AS casted_date";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>CAST()</h2>";
echo "Casted date: " . $row['casted_date'];
?>
