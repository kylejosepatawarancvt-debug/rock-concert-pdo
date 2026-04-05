<?php
include 'dbconfig.php';

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $ticket = $_POST['ticket_type'];
    $date = $_POST['concert_date'];

    $sql = "INSERT INTO attendees (name, age, ticket_type, concert_date)
            VALUES ('$name', '$age', '$ticket', '$date')";

    $conn->exec($sql);

    echo "✅ Record added successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Attendee</title>
</head>
<body>

<h2>Add New Attendee</h2>

<form method="POST">
    Name: <input type="text" name="name"><br><br>
    Age: <input type="number" name="age"><br><br>
    Ticket Type: <input type="text" name="ticket_type"><br><br>
    Date: <input type="date" name="concert_date"><br><br>

    <button type="submit" name="submit">Add</button>
</form>

</body>
</html>