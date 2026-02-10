<?php
require "db.php";

$sql = "SELECT name, ASCII(name) AS ascii_value FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>ASCII() Function Output</h2>";
echo "<table border='1' cellpadding='10'>";
echo "<tr>
        <th>Name</th>
        <th>ASCII Value (First Character)</th>
      </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['ascii_value']}</td>
          </tr>";
}

echo "</table>";
?>