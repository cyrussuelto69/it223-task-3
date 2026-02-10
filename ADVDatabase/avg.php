<?php
require "db.php";

$sql = "SELECT AVG(grade) AS average_grade FROM students";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>AVG() Output</h2>";
echo "Average Grade: " . $row['average_grade'];
?>
