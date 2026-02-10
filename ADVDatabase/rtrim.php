<?php
require "db.php";

$sql = "SELECT RTRIM('Sample Text   ') AS trimmed_text";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>RTRIM() Function Output</h2>";
echo "<p>'{$row['trimmed_text']}'</p>";
?>
