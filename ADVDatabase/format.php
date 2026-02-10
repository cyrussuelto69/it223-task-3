<?php
require "db.php";

$sql = "SELECT name, FORMAT(grade, 2) AS formatted_grade FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>FORMAT() Function Output</h2>";
echo "<table border='1' cellpadding='10'>
        <tr>
            <th>Name</th>
            <th>Formatted Grade</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['formatted_grade']}</td>
          </tr>";
}

echo "</table>";
?>