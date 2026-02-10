<?php
require "db.php";

$sql = "SELECT name, REVERSE(name) AS reversed FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>REVERSE() Function Output</h2>";
echo "<table border='1' cellpadding='10'>
        <tr>
            <th>Original Name</th>
            <th>Reversed Name</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['reversed']}</td>
          </tr>";
}

echo "</table>";
?>
