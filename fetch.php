<?php
include 'dbconfig.php';

$stmt = $conn->query("SELECT * FROM attendees");
$row = $stmt->fetch();

echo "<pre>";
print_r($row);
echo "</pre>";
?>