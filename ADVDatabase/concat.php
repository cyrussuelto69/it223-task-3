<?php
require "db.php";

$sql = "SELECT CONCAT(name, ' - ', course) AS combined FROM  students";
$result = mysqli_query($conn, $sql);

echo "<h2>CONCAT() Function Output</h2>";

while($row = mysqli_fetch_assoc($result)){
    echo $row ['combined'] . "<br>";
}

?>