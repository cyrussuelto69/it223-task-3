<?php
require "db.php";

$sql = "SELECT name, grade, grade MOD 5 AS remainder FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>MOD() Output</h2>";
echo "<table border='1' cellpadding='10'>
        <tr>
            <th>Name</th>
            <th>Grade</th>
            <th>Remainder (Grade MOD 5)</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['grade']}</td>
            <td>{$row['remainder']}</td>
          </tr>";
}

echo "</table>";
?>
