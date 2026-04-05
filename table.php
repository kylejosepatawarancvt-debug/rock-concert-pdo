<?php
include 'dbconfig.php';

$stmt = $conn->query("SELECT * FROM attendees");
$rows = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Rock Concert Attendees</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #0f172a;
            color: white;
        }

        .wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .card {
            background: #1e293b;
            padding: 30px;
            border-radius: 15px;
            width: 90%;
            max-width: 900px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 10px;
        }

        th {
            background: #38bdf8;
            color: black;
            padding: 12px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #334155;
            text-align: center;
        }

        tr:hover {
            background: #334155;
        }

    </style>
</head>

<body>

<div class="wrapper">
    <div class="card">
        <h1>🎸 Rock Concert Attendees</h1>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Age</th>
                <th>Ticket</th>
                <th>Date</th>
            </tr>

            <?php foreach($rows as $row): ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['name']; ?></td>
                <td><?= $row['age']; ?></td>
                <td><?= $row['ticket_type']; ?></td>
                <td><?= $row['concert_date']; ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

    </div>
</div>

</body>
</html>