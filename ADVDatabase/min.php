<?php
require "db.php";

$sql = "SELECT MIN(grade) as minimum_grade FROM students;";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2> Min() Output </h2>";
echo "Lowest Grade: " . $row ['minimum_grade'];
?>