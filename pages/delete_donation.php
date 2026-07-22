<?php
require '../db.php';

if (!isset($_GET['id'])) {
    die("Donation ID is required.");
}

$donation_id = $_GET['id'];

$stmt = $pdo->prepare("
    SELECT 
        d.donation_id,
        s.name AS supporter_name,
        d.date,
        d.amount
    FROM donation d
    INNER JOIN supporter s ON d.supporter_id = s.supporter_id
    WHERE d.donation_id = :donation_id
");

$stmt->execute([
    ':donation_id' => $donation_id
]);

$donation = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$donation) {
    die("Donation not found.");
}
// Only delete the record after the user confirms the action
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $delete = $pdo->prepare("
            DELETE FROM donation
            WHERE donation_id = :donation_id
        ");

        $delete->execute([
            ':donation_id' => $donation_id
        ]);

        header("Location: manage_donations.php");
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        echo "Unable to delete the donation. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Delete Donation</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Delete Donation</h1>

<p class="summary-box">
    Are you sure you want to delete this donation record? This should only be done if the donation was entered by mistake.
</p>

<table class="report-table">
    <tr>
        <th>Donation ID</th>
        <th>Supporter</th>
        <th>Date</th>
        <th>Amount</th>
    </tr>
    <tr>
        <td><?php echo htmlspecialchars($donation['donation_id']); ?></td>
        <td><?php echo htmlspecialchars($donation['supporter_name']); ?></td>
        <td><?php echo htmlspecialchars($donation['date']); ?></td>
        <td>£<?php echo htmlspecialchars(number_format($donation['amount'], 2)); ?></td>
    </tr>
</table>

<form method="POST">
    <button type="submit" class="delete-button">Confirm Delete</button>
    <a href="manage_donations.php" class="secondary-button">Cancel</a>
</form>

</body>
</html>
