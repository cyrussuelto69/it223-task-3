<?php
require "db.php";

$sql = "SELECT name, CHAR_LENGTH(name) AS char_count FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>CHAR_LENGTH() Function Output</h2>";
echo "<table border='1' cellpadding='10'>";
echo "<tr>
        <th>Name</th>
        <th>Character Length</th>
      </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['char_count']}</td>
          </tr>";
}

echo "</table>";
?>