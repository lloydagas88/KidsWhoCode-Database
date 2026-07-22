<?php
require '../db.php';

$sql = "
    SELECT 
        s.session_id,
        s.name AS session_name,
        s.date,
        sc.name AS school_name,
        sc.location,
        s.vol_capacity,
        s.cust_capacity
    FROM session s
    INNER JOIN school sc ON s.school_id = sc.school_id
    ORDER BY s.date ASC
";

$stmt = $pdo->query($sql);
$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>View Sessions</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Code Jam Sessions Report</h1>

<a href="../index.php" class="secondary-button">
    Back to Dashboard
</a>

<table class="report-table">
    <tr>
        <th>Session ID</th>
        <th>Session Name</th>
        <th>Date</th>
        <th>School</th>
        <th>Location</th>
        <th>Volunteer Capacity</th>
        <th>Customer Capacity</th>
    </tr>

    <?php foreach ($sessions as $session): ?>
    <tr>
        <td><?php echo htmlspecialchars($session['session_id']); ?></td>
        <td><?php echo htmlspecialchars($session['session_name']); ?></td>
        <td><?php echo htmlspecialchars($session['date']); ?></td>
        <td><?php echo htmlspecialchars($session['school_name']); ?></td>
        <td><?php echo htmlspecialchars($session['location']); ?></td>
        <td><?php echo htmlspecialchars($session['vol_capacity']); ?></td>
        <td><?php echo htmlspecialchars($session['cust_capacity']); ?></td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>