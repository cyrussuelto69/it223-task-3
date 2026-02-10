<?php
require "db.php";

$sql = "SELECT CONVERT('2026-02-05', DATE) AS converted_date";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>CONVERT()</h2>";
echo "Converted Date: " . $row['converted_date'];
?>
