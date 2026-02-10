<?php
require "db.php";

$sql = "SELECT DATE_SUB(CURRENT_DATE(), INTERVAL 7 DAY) AS date_minus_7";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>DATE_SUB()</h2>";
echo "Date 7 days ago: " . $row['date_minus_7'];
?>
