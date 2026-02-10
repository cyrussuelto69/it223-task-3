<?php
require "db.php";

$sql = "SELECT name, created_at, ADDTIME(created_at, '00:34:29') AS new_time FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>ADDTIME() Output</h2>";
echo "<table border='1' cellpadding='10'>
        <tr>
            <th>Name</th>
            <th>Original DateTime</th>
            <th>DateTime + 2h 30m</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['created_at']}</td>
            <td>{$row['new_time']}</td>
          </tr>";
}

echo "</table>";
?>
