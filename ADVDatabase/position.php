<?php
require "db.php";

$sql = "SELECT name, POSITION('a' IN name) AS position FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>POSITION() Function Output</h2>";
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
