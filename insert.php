<?php
include 'dbconfig.php';

$sql = "INSERT INTO attendees (name, age, ticket_type, concert_date)
        VALUES ('New User', 22, 'VIP', '2026-04-12')";

$conn->exec($sql);

echo "Record inserted successfully";
?>