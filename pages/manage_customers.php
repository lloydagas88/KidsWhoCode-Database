<?php
require '../db.php';

$stmt = $pdo->query("
    SELECT customer_id, name, contact, medical
    FROM customer
    ORDER BY name ASC
");

$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Customers</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Manage Customers</h1>

<a href="add_customer.php" class="action-button">Add New Customer</a>
<a href="../index.php" class="secondary-button">Back to Dashboard</a>

<table class="report-table">
    <tr>
        <th>Customer ID</th>
        <th>Name</th>
        <th>Contact</th>
        <th>Medical Information</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($customers as $customer): ?>
    <tr>
        <td><?php echo htmlspecialchars($customer['customer_id']); ?></td>
        <td><?php echo htmlspecialchars($customer['name']); ?></td>
        <td><?php echo htmlspecialchars($customer['contact']); ?></td>
        <td><?php echo htmlspecialchars($customer['medical'] ?? 'None recorded'); ?></td>
        <td>
            <a class="table-action" href="edit_customer.php?id=<?php echo $customer['customer_id']; ?>">Edit</a>
            <a class="table-action delete-action" href="delete_customer.php?id=<?php echo $customer['customer_id']; ?>">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>