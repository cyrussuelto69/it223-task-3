<?php
require "db.php";

$sql = "SELECT DATABASE() AS db_name";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>DATABASE()</h2>";
echo "Database Name: " . $row['db_name'];
?>
