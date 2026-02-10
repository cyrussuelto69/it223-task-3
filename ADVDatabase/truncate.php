<?php
require "db.php";

$sql = "SELECT name, grade, TRUNCATE(grade / 3, 1) AS truncated_value FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>TRUNCATE() Output</h2>";
echo "<table border='1' cellpadding='10'>
        <tr>
            <th>Name</th>
            <th>Grade</th>
            <th>Truncated (Grade / 3)</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['grade']}</td>
            <td>{$row['truncated_value']}</td>
          </tr>";
}

echo "</table>";
?>
