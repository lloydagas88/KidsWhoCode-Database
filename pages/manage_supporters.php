<?php
require '../db.php';

$stmt = $pdo->query("
    SELECT supporter_id, name, contact
    FROM supporter
    ORDER BY name ASC
");

$supporters = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Supporters</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Manage Supporters</h1>

<a href="add_supporter.php" class="action-button">Add New Supporter</a>
<a href="../index.php" class="secondary-button">Back to Dashboard</a>

<table class="report-table">
    <tr>
        <th>Supporter ID</th>
        <th>Name</th>
        <th>Contact</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($supporters as $supporter): ?>
    <tr>
        <td><?php echo htmlspecialchars($supporter['supporter_id']); ?></td>
        <td><?php echo htmlspecialchars($supporter['name']); ?></td>
        <td><?php echo htmlspecialchars($supporter['contact']); ?></td>
        <td>
            <a class="table-action" href="edit_supporter.php?id=<?php echo $supporter['supporter_id']; ?>">Edit</a>
            <a class="table-action delete-action" href="delete_supporter.php?id=<?php echo $supporter['supporter_id']; ?>">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>