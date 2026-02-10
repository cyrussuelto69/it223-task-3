<?php
require "db.php";

$sql = "SELECT name, LOG(grade) AS log_value FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>LOG() Output</h2>";
echo "<table border='1' cellpadding='10'>
        <tr>
            <th>Name</th>
            <th>LOG(Grade)</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['log_value']}</td>
          </tr>";
}

echo "</table>";
?>
