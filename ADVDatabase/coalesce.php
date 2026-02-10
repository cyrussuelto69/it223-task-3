<?php
require "db.php";

$sql = "SELECT COALESCE(NULL, NULL, 'Not_null') AS result";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>COALESCE()</h2>";
echo "Result: " . $row['result'];
?>
