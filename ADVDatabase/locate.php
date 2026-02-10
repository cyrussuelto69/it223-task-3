<?php
require "db.php";

$sql = "SELECT name, LOCATE('r', name) AS position FRom students;";
$result = mysqli_query($conn, $sql);

echo "<h2>LOCATE() Function Output</h2>";
echo "<table border='1' cellpadding='10'>
        <tr>
            <th>Name</th>
            <th>Position of 'a'</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['position']}</td>
          </tr>";
}

echo "</table>";
?>