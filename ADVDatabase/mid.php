<?php
require "db.php";

$sql = "SELECT name, MID(name, 1, 4) AS extracted FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>MID() Function Output</h2>";
echo "<table border='1' cellpadding='10'>
        <tr>
            <th>Name</th>
            <th>First 4 Characters</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['extracted']}</td>
          </tr>";
}

echo "</table>";
?>
