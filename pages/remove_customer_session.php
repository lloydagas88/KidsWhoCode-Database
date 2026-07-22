<?php
require '../db.php';

if (!isset($_GET['customer_id']) || !isset($_GET['session_id'])) {
    die("Customer and session are required.");
}

$customer_id = $_GET['customer_id'];
$session_id = $_GET['session_id'];

$stmt = $pdo->prepare("
    SELECT
        c.customer_id,
        c.name AS customer_name,
        s.session_id,
        s.name AS session_name,
        s.date
    FROM customersession cs
    INNER JOIN customer c ON cs.customer_id = c.customer_id
    INNER JOIN session s ON cs.session_id = s.session_id
    WHERE cs.customer_id = :customer_id
    AND cs.session_id = :session_id
");

$stmt->execute([
    ':customer_id' => $customer_id,
    ':session_id' => $session_id
]);

$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$record) {
    die("Registration record not found.");
}
// Remove the customer registration from the selected session
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $delete = $pdo->prepare("
        DELETE FROM customersession
        WHERE customer_id = :customer_id
        AND session_id = :session_id
    ");

    $delete->execute([
        ':customer_id' => $customer_id,
        ':session_id' => $session_id
    ]);

    header("Location: session_register.php?session_id=" . urlencode($session_id));
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Remove Customer from Session</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Remove Customer from Session</h1>

<p class="summary-box">
    Are you sure you want to remove this customer from the selected session?
</p>

<table class="report-table">
    <tr>
        <th>Customer ID</th>
        <th>Customer Name</th>
        <th>Session ID</th>
        <th>Session Name</th>
        <th>Date</th>
    </tr>
    <tr>
        <td><?php echo htmlspecialchars($record['customer_id']); ?></td>
        <td><?php echo htmlspecialchars($record['customer_name']); ?></td>
        <td><?php echo htmlspecialchars($record['session_id']); ?></td>
        <td><?php echo htmlspecialchars($record['session_name']); ?></td>
        <td><?php echo htmlspecialchars($record['date']); ?></td>
    </tr>
</table>

<form method="POST" class="confirm-form">
    <button type="submit" class="delete-button">Confirm Remove</button>
    <a href="session_register.php?session_id=<?php echo htmlspecialchars($session_id); ?>" class="secondary-button">Cancel</a>
</form>

</body>
</html>