<?php
require '../db.php';

$stmt = $pdo->query("
    SELECT school_id, name, contact, location
    FROM school
    ORDER BY name ASC
");

$schools = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Schools</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Manage Schools</h1>

<a href="add_school.php" class="action-button">Add New School</a>
<a href="../index.php" class="secondary-button">Back to Dashboard</a>

<table class="report-table">
    <tr>
        <th>School ID</th>
        <th>Name</th>
        <th>Contact</th>
        <th>Location</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($schools as $school): ?>
    <tr>
        <td><?php echo htmlspecialchars($school['school_id']); ?></td>
        <td><?php echo htmlspecialchars($school['name']); ?></td>
        <td><?php echo htmlspecialchars($school['contact']); ?></td>
        <td><?php echo htmlspecialchars($school['location']); ?></td>
        <td>
            <a class="table-action" href="edit_school.php?id=<?php echo $school['school_id']; ?>">Edit</a>
            <a class="table-action delete-action" href="delete_school.php?id=<?php echo $school['school_id']; ?>">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>