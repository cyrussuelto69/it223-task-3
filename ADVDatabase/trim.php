<?php
require "db.php";

$sql = "SELECT TRIM('   Sample Text   ') AS trimmed_text";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>TRIM() Function Output</h2>";
echo "<p>'{$row['trimmed_text']}'</p>";
?>
