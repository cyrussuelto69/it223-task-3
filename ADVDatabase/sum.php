<?php
require "db.php";

$sql = "SELECT SUM(grade) AS total_grade FROM students";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>SUM() Output</h2>";
echo "Total of All Grades: " . $row['total_grade'];
?>
