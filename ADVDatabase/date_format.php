<?php
require "db.php";

$sql = "SELECT DATE_FORMAT(CURRENT_DATE(), '%M %d, %Y') AS formatted_date";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>DATE_FORMAT()</h2>";
echo "Formatted date: " . $row['formatted_date'];
?>
