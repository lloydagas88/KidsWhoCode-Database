<?php
require '../db.php';

$stmt = $pdo->query("
    SELECT volunteer_id, name, contact
    FROM volunteer
    ORDER BY name ASC
");

$volunteers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Volunteers</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Manage Volunteers</h1>

<a href="add_volunteer.php" class="action-button">Add New Volunteer</a>
<a href="../index.php" class="secondary-button">Back to Dashboard</a>

<table class="report-table">
    <tr>
        <th>Volunteer ID</th>
        <th>Name</th>
        <th>Contact</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($volunteers as $volunteer): ?>
    <tr>
        <td><?php echo htmlspecialchars($volunteer['volunteer_id']); ?></td>
        <td><?php echo htmlspecialchars($volunteer['name']); ?></td>
        <td><?php echo htmlspecialchars($volunteer['contact']); ?></td>
        <td>
            <a class="table-action" href="edit_volunteer.php?id=<?php echo $volunteer['volunteer_id']; ?>">Edit</a>

            <a class="table-action delete-action"
               href="delete_volunteer.php?id=<?php echo $volunteer['volunteer_id']; ?>">
               Delete
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>