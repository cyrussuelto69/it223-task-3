<?php
require "db.php";

$sql = "SELECT GREATEST(10, 45, 32, 8) AS result";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>GREATEST() Output</h2>";
echo "Result: " . $row['result'];
?>
