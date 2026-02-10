<?php
require "db.php";

$sql = "SELECT ACOS(0.25) AS result";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>ACOS() Output</h2>";
echo "Result: " . $row['result'];
?>
