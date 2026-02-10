<?php
require "db.php";

$sql = "SELECT name, LOWER(name) AS lowercase_name FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>LOWER() Function Output</h2>";

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['lowercase_name'] . "<br>";
}
?>