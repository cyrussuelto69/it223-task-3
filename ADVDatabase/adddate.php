<?php
require "db.php";

$sql = "SELECT name, created_at, ADDDATE(created_at, 7) AS new_date FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>ADDDATE() Output</h2>";
echo "<table border='1' cellpadding='10'>
        <tr>
            <th>Name</th>
            <th>Original Date</th>
            <th>Date + 7 Days</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['created_at']}</td>
            <td>{$row['new_date']}</td>
          </tr>";
}

echo "</table>";
?>
