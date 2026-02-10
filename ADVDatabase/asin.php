<?php
require "db.php";

$sql = "SELECT ASIN(0.5) AS result";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>ASIN() Output</h2>";
echo "Result: " . $row['result'];
?>
