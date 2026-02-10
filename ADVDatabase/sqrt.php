<?php
require "db.php";

$sql = "SELECT name, grade, SQRT(grade) AS sqrt_value FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>SQRT() Output</h2>";
echo "<table border='1' cellpadding='10'>
        <tr>
            <th>Name</th>
            <th>Grade</th>
            <th>Square Root</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['grade']}</td>
            <td>{$row['sqrt_value']}</td>
          </tr>";
}

echo "</table>";
?>
