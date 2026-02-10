<?php
require "db.php";

$sql = "SELECT RAND() AS random_value";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>RAND() Output</h2>";
echo "Random Number: " . $row['random_value'];
?>
