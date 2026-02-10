<?php
require "db.php";

$sql = "SELECT DATE(CURRENT_TIMESTAMP()) AS only_date";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>DATE()</h2>";
echo "Date only: " . $row['only_date'];
?>
