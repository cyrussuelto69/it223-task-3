<?php
require "db.php";

$sql = "SELECT CONCAT_WS(' | ', name, course, grade) AS combined FROM students";
$result = mysqli_query($conn, $sql);

echo "<h2>CONCAT_WS() Function Output</h2>";

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['combined'] . "<br>";
}
?>
