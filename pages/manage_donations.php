<?php
require '../db.php';

$stmt = $pdo->query("
    SELECT 
        d.donation_id,
        s.name AS supporter_name,
        d.date,
        d.amount
    FROM donation d
    INNER JOIN supporter s ON d.supporter_id = s.supporter_id
    ORDER BY d.date DESC
");

$donations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Donations</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Manage Donations</h1>

<a href="add_donation.php" class="action-button">Record New Donation</a>
<a href="../index.php" class="secondary-button">Back to Dashboard</a>

<table class="report-table">
    <tr>
        <th>Donation ID</th>
        <th>Supporter</th>
        <th>Date</th>
        <th>Amount</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($donations as $donation): ?>
    <tr>
        <td><?php echo htmlspecialchars($donation['donation_id']); ?></td>
        <td><?php echo htmlspecialchars($donation['supporter_name']); ?></td>
        <td><?php echo htmlspecialchars($donation['date']); ?></td>
        <td>£<?php echo htmlspecialchars(number_format($donation['amount'], 2)); ?></td>
        <td>
            <a class="table-action" href="edit_donation.php?id=<?php echo $donation['donation_id']; ?>">Edit</a>
            <a class="table-action delete-action" href="delete_donation.php?id=<?php echo $donation['donation_id']; ?>">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>