<?php
require "db.php";

$sql = "SELECT BINARY 'HELLO' = 'hello' AS result";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>BINARY</h2>";
echo "Is 'HELLO' equal to 'hello'? " . $row['result'];
?>
