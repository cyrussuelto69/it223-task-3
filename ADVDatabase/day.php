<?php
require "db.php";

$sql = "SELECT DAY(CURRENT_DATE()) AS day_today";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>DAY()</h2>";
echo "Day today: " . $row['day_today'];
?>
