<?php
require "db.php";

$sql = "SELECT name, RIGHT(name, 4) AS right_part FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>RIGHT() Function Output</h2>";
echo "<table border='1' cellpadding='10'>
        <tr>
            <th>Name</th>
            <th>Last 4 Characters</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['right_part']}</td>
          </tr>";
}

echo "</table>";
?>
