<?php
require "db.php";

$sql = "SELECT CURRENT_TIMESTAMP() AS now_time";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>CURRENT_TIMESTAMP() Output</h2>";
echo "Current Date & Time: " . $row['now_time'];
?>
