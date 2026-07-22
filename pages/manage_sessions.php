<?php
require '../db.php';

$stmt = $pdo->query("
    SELECT 
        s.session_id,
        s.name AS session_name,
        s.date,
        sc.name AS school_name,
        s.vol_capacity,
        s.cust_capacity
    FROM session s
    INNER JOIN school sc ON s.school_id = sc.school_id
    ORDER BY s.date ASC
");

$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Sessions</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Manage Sessions</h1>

<a href="add_session.php" class="action-button">Add New Session</a>
<a href="../index.php" class="secondary-button">Back to Dashboard</a>

<table class="report-table">
    <tr>
        <th>Session ID</th>
        <th>Session Name</th>
        <th>Date</th>
        <th>School</th>
        <th>Volunteer Capacity</th>
        <th>Customer Capacity</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($sessions as $session): ?>
    <tr>
        <td><?php echo htmlspecialchars($session['session_id']); ?></td>
        <td><?php echo htmlspecialchars($session['session_name']); ?></td>
        <td><?php echo htmlspecialchars($session['date']); ?></td>
        <td><?php echo htmlspecialchars($session['school_name']); ?></td>
        <td><?php echo htmlspecialchars($session['vol_capacity']); ?></td>
        <td><?php echo htmlspecialchars($session['cust_capacity']); ?></td>
        <td>
            <a class="table-action" href="edit_session.php?id=<?php echo $session['session_id']; ?>">Edit</a>
            <a class="table-action delete-action" href="delete_session.php?id=<?php echo $session['session_id']; ?>">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>