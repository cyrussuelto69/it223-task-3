<?php
require "db.php";

$sql = "SELECT name, grade, RPAD(grade, 5, '0') AS padded_grade FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>RPAD() Function Output</h2>";
echo "<table border='1' cellpadding='10'>
        <tr>
            <th>Name</th>
            <th>Original Grade</th>
            <th>RPAD Result</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['grade']}</td>
            <td>{$row['padded_grade']}</td>
          </tr>";
}

echo "</table>";
?>
