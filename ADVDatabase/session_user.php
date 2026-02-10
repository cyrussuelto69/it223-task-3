<?php
require "db.php";

$sql = "SELECT SESSION_USER() AS session_user";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>SESSION_USER()</h2>";
echo "Session User: " . $row['session_user'];
?>
