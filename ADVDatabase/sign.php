<?php
require "db.php";

$sql = "SELECT name, grade, SIGN(grade - 90) AS sign_value FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>SIGN() Output</h2>";
echo "<table border='1' cellpadding='10'>
        <tr>
            <th>Name</th>
            <th>Grade</th>
            <th>SIGN(Grade - 90)</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['grade']}</td>
            <td>{$row['sign_value']}</td>
          </tr>";
}

echo "</table>";
?>
