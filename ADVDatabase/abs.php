<?php
require "db.php";

$sql = "SELECT ABS(-75) AS result";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>ABS() Function Output</h2>";
echo "<p>Result: {$row['result']}</p>";
?>
