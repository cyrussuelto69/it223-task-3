<?php
require "db.php";

$sql = "SELECT BIN(10) AS binary_value";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>BIN()</h2>";
echo "Binary of 10: " . $row['binary_value'];
?>
