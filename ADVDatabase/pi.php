<?php
require "db.php";

$sql = "SELECT PI() as pi_value";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>PI() Output</h2>";
echo "PI value: " . $row['pi_value'];
?>