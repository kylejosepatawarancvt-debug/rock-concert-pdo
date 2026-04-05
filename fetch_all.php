<?php
include 'dbconfig.php';

$stmt = $conn->query("SELECT * FROM attendees");
$data = $stmt->fetchAll();

echo "<h2>All Attendees (Debug View)</h2>";
echo "<pre>";
print_r($data);
echo "</pre>";
?>