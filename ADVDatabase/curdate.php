<?php
require "db.php";

$sql = "SELECT CURDATE() AS today";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>CURDATE() Output</h2>";
echo "Today's Date: " . $row['today'];
?>
