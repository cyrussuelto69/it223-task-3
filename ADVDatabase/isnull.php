<?php
require "db.php";

$sql = "SELECT ISNULL(1) AS result;";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>IS NULL</h2>";
echo "Result: " . $row['result'];
?>
