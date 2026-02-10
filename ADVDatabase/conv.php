<?php
require "db.php";

$sql = "SELECT CONV(15, 10, 2) AS converted";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>CONV()</h2>";
echo "Hex A to Decimal: " . $row['converted'];
?>
