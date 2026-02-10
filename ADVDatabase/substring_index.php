<?php
require "db.php";

$sql = "SELECT name, SUBSTRING_INDEX(name, ' ', 1) AS first_name FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>SUBSTRING_INDEX() Function Output</h2>";
echo "<table border='1' cellpadding='10'>
        <tr>
            <th>Full Name</th>
            <th>First Name</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['first_name']}</td>
          </tr>";
}

echo "</table>";
?>
