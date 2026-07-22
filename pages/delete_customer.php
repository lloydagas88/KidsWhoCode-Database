<?php
require '../db.php';

if (!isset($_GET['id'])) {
    die("Customer ID is required.");
}

$customer_id = $_GET['id'];

$stmt = $pdo->prepare("
    SELECT *
    FROM customer
    WHERE customer_id = :customer_id
");

$stmt->execute([
    ':customer_id' => $customer_id
]);

$customer = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$customer) {
    die("Customer not found.");
}
// Only delete the record after the user confirms the action
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $delete = $pdo->prepare("
            DELETE FROM customer
            WHERE customer_id = :customer_id
        ");

        $delete->execute([
            ':customer_id' => $customer_id
        ]);

        header("Location: manage_customers.php");
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        echo "Unable to delete the customer. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Delete Customer</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Delete Customer</h1>

<p class="summary-box">
    Are you sure you want to delete this customer?
</p>

<table class="report-table">
    <tr>
        <th>Customer ID</th>
        <th>Name</th>
        <th>Contact</th>
        <th>Medical Information</th>
    </tr>
    <tr>
        <td><?php echo htmlspecialchars($customer['customer_id']); ?></td>
        <td><?php echo htmlspecialchars($customer['name']); ?></td>
        <td><?php echo htmlspecialchars($customer['contact']); ?></td>
        <td><?php echo htmlspecialchars($customer['medical'] ?? 'None recorded'); ?></td>
    </tr>
</table>

<form method="POST">
    <button type="submit" class="delete-button">Confirm Delete</button>
    <a href="manage_customers.php" class="secondary-button">Cancel</a>
</form>

</body>
</html>
