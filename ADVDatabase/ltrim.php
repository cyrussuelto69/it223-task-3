<?php
require "db.php";

$sql = "SELECT LTRIM('   Sample Text') AS trimmed_text";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>LTRIM() Function Output</h2>";
echo "<p>'{$row['trimmed_text']}'</p>";
?>
