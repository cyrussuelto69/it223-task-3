<?php
require "db.php";

$sql = "SELECT IF(80 >= 75, 'Passed', 'Failed') AS result";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>IF()</h2>";
echo "Result: " . $row['result'];
?>
