<?php
require "db.php";

$sql = "SELECT NOW() AS now_time";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>NOW()</h2>";
echo "Current date & time: " . $row['now_time'];
?>
