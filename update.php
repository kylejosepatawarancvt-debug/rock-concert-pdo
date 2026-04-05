<?php
include 'dbconfig.php';

$sql = "UPDATE attendees 
        SET ticket_type = 'VIP' 
        WHERE id = 2";

$conn->exec($sql);

echo "Record updated successfully";
?>