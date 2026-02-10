<?php
require "db.php";

$sql = "SELECT name, grade, SIN(RADIANS(grade)) AS sin_value FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>SIN() Output</h2>";
echo "<table border='1' cellpadding='10'>
        <tr>
            <th>Name</th>
            <th>Grade (Degrees)</th>
            <th>Sine Value</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['grade']}</td>
            <td>{$row['sin_value']}</td>
          </tr>";
}

echo "</table>";
?>
