<?php
require "db.php";

$sql = "SELECT FLOOR(4.9) AS result";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>FLOOR() Output</h2>";
echo "Result: " . $row['result'];
?>
