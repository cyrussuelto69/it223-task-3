<?php
require "db.php";

$sql = "
SELECT 
  CASE 
    WHEN 85 >= 75 THEN 'Passed'
    ELSE 'Failed'
  END AS status
";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

echo "<h2>CASE</h2>";
echo "Result: " . $row['status'];
?>
