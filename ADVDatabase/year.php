<?php
require "db.php";

$sql = "SELECT YEAR(CURRENT_DATE()) AS year_today";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>YEAR()</h2>";
echo "Year today: " . $row['year_today'];
?>
