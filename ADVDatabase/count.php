<?php
include 'db.php';

$sql = "SELECT COUNT(*) AS  Total FROM students";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

echo "<h3>Total Students: " . $row['Total'] . "</h3>";
?>