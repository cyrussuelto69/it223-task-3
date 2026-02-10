<?php
require "db.php";

$sql = "SELECT IFNULL(NULL, 'Default Value') AS result";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>IFNULL()</h2>";
echo "Result: " . $row['result'];
?>
