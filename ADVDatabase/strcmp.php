<?php
require "db.php";

$sql = "SELECT name, STRCMP(name, 'Axell Rose') AS comparison FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>STRCMP() Function Output</h2>";
echo "<table border='1' cellpadding='10'>
        <tr>
            <th>Name</th>
            <th>Comparison Result</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['comparison']}</td>
          </tr>";
}

echo "</table>";
?>
