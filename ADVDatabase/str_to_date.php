<?php
require "db.php";

$sql = "SELECT STR_TO_DATE('05-02-2026', '%d-%m-%Y') AS converted_date";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>STR_TO_DATE()</h2>";
echo "Converted date: " . $row['converted_date'];
?>
