<?php
require "db.php";

$sql = "SELECT UPPER(name) AS uppercased FROM students;";
$result = mysqli_query($conn, $sql);


echo "<h3>Upper()</h3>";
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['uppercased'] . "<br>";
}
?>

