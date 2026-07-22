<?php
require '../db.php';

$error_message = "";

if (isset($_GET['error'])) {
    if ($_GET['error'] == "missing") {
        $error_message = "Supporter, date and amount are required.";
    } elseif ($_GET['error'] == "amount") {
        $error_message = "Donation amount must be greater than 0.";
    } elseif ($_GET['error'] == "date") {
        $error_message = "Donation date cannot be in the future.";
    } elseif ($_GET['error'] == "database") {
        $error_message = "The donation could not be saved. Please try again.";
    }
}

$stmt = $pdo->query("
    SELECT supporter_id, name
    FROM supporter
    ORDER BY name ASC
");

$supporters = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Record Donation</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Record Donation</h1>

<?php if (!empty($error_message)): ?>
    <p class="error-box"><?php echo htmlspecialchars($error_message); ?></p>
<?php endif; ?>

<form action="insert_donation.php" method="POST">

    <label>Supporter:</label>
    <select name="supporter_id" required>
        <option value="">Select Supporter</option>

        <?php foreach ($supporters as $supporter): ?>
            <option value="<?php echo htmlspecialchars($supporter['supporter_id']); ?>">
                <?php echo htmlspecialchars($supporter['name']); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Date:</label>
    <input type="date" name="date" required>

    <label>Amount (£):</label>
    <input type="number" step="0.01" min="0.01" name="amount" required>

    <button type="submit" class="action-button">Record Donation</button>

    <a href="manage_donations.php" class="secondary-button">Cancel</a>

</form>

</body>
</html>