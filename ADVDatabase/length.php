<?php
require "db.php";

$sql = "SELECT name, LENGTH(name) AS byte_length FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>LENGTH() Function Output</h2>";
echo "<table border='1' cellpadding='10'>
        <tr>
            <th>Name</th>
            <th>Length (Bytes)</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['byte_length']}</td>
          </tr>";
}

echo "</table>";
?>
 