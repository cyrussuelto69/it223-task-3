<?php
require "db.php";

$sql = "SELECT name, course, FIND_IN_SET(course, 'BSIS,BSIT,BACOMM') AS position 
        FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>FIND_IN_SET() Function Output</h2>";
echo "<table border='1' cellpadding='10'>
        <tr>
            <th>Name</th>
            <th>Course</th>
            <th>Position</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['course']}</td>
            <td>{$row['position']}</td>
          </tr>";
}

echo "</table>";
?>
