<?php
require "db.php";

$sql = "SELECT name, INSERT(name, 1, 0, 'Student: ') AS modified_name FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>INSERT() Function Output</h2>";
echo "<table border='1' cellpadding='10'>
        <tr>
            <th>Original Name</th>
            <th>Modified Name</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['modified_name']}</td>
          </tr>";
}

echo "</table>";
?>
