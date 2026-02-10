<?php
require "db.php";

$sql = "SELECT NULLIF(5, 5) AS result";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>NULLIF()</h2>";
var_dump($row['result']);
?>
