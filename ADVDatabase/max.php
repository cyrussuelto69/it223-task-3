<?php
require "db.php";

$sql = "SELECT MAX(grade) AS max_grade FROM students";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>MAX() Output</h2>";
echo "Highest Grade: " . $row['max_grade'];
?>
