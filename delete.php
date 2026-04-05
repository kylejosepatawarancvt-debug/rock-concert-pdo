<?php
include 'dbconfig.php';

$sql = "DELETE FROM attendees WHERE id = 1";

$conn->exec($sql);

echo "Record deleted successfully";
?>