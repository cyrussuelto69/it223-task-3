<?php
require "db.php";

$sql = "SELECT name, grade, ROUND(grade / 3, 2) AS rounded_value FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>ROUND() Output</h2>";
echo "<table border='1' cellpadding='10'>
        <tr>
            <th>Name</th>
            <th>Grade</th>
            <th>Rounded (Grade / 3)</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['grade']}</td>
            <td>{$row['rounded_value']}</td>
          </tr>";
}

echo "</table>";
?>
