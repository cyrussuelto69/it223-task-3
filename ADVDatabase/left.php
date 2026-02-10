<?php
require "db.php";

$sql = "SELECT name, LEFT(name, 4) AS left_part FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>LEFT() Function Output</h2>";
echo "<table border='1' cellpadding='10'>
        <tr>
            <th>Name</th>
            <th>First 4 Characters</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['left_part']}</td>
          </tr>";
}

echo "</table>";
?>