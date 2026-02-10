<?php
require "db.php";

$sql = "SELECT VERSION() AS current_version;";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h3>Version()</h3>";
echo "Current Version: " . $row['current_version'];

?>