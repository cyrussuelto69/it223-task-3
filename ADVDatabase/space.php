<?php
require "db.php";

$sql = "SELECT CONCAT('Hi', SPACE(5), 'There') AS spaced_text";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>SPACE() Function Output</h2>";
echo "<pre>'{$row['spaced_text']}'</pre>";
?>
