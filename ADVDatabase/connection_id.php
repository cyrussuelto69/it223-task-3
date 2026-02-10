<?php
require "db.php";

$sql = "SELECT CONNECTION_ID() AS conn_id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>CONNECTION_ID()</h2>";
echo "Connection ID: " . $row['conn_id'];
?>
