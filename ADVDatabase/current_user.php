<?php
require "db.php";

$sql = "SELECT CURRENT_USER() AS db_user";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>CURRENT_USER()</h2>";
echo "Current User: " . $row['db_user'];
?>
