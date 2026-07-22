<?php
require '../db.php';

$error_message = "";

if (!isset($_GET['id'])) {
    die("Donation ID is required.");
}

$donation_id = $_GET['id'];

$stmtSupporters = $pdo->query("
    SELECT supporter_id, name
    FROM supporter
    ORDER BY name ASC
");

$supporters = $stmtSupporters->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("
    SELECT *
    FROM donation
    WHERE donation_id = :donation_id
");

$stmt->execute([
    ':donation_id' => $donation_id
]);

$donation = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$donation) {
    die("Donation not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $supporter_id = $_POST['supporter_id'];
    $date = $_POST['date'];
    $amount = $_POST['amount'];

    // Validate required fields before updating the record
    if (empty($supporter_id) || empty($date) || empty($amount)) {
        $error_message = "Supporter, date and amount are required.";
    } elseif ($amount <= 0) {
        $error_message = "Donation amount must be greater than 0.";
    } elseif ($date > date("Y-m-d")) {
        $error_message = "Donation date cannot be in the future.";
    } else {

        try {
            $update = $pdo->prepare("
                UPDATE donation
                SET
                    supporter_id = :supporter_id,
                    date = :date,
                    amount = :amount
                WHERE donation_id = :donation_id
            ");

            $update->execute([
                ':supporter_id' => $supporter_id,
                ':date' => $date,
                ':amount' => $amount,
                ':donation_id' => $donation_id
            ]);

            header("Location: manage_donations.php");
            exit;

        } catch (PDOException $e) {
            $error_message = "The donation record could not be updated. Please try again.";
        }

    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Donation</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Edit Donation</h1>

<?php if (!empty($error_message)): ?>
    <p class="error-box"><?php echo htmlspecialchars($error_message); ?></p>
<?php endif; ?>

<form method="POST">

    <label>Supporter:</label>
    <select name="supporter_id" required>
        <?php foreach ($supporters as $supporter): ?>
            <option value="<?php echo htmlspecialchars($supporter['supporter_id']); ?>"
                <?php if (($_POST['supporter_id'] ?? $donation['supporter_id']) == $supporter['supporter_id']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($supporter['name']); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Date:</label>
    <input type="date" name="date"
        value="<?php echo htmlspecialchars($_POST['date'] ?? $donation['date']); ?>" required>

    <label>Amount (£):</label>
    <input type="number" step="0.01" min="0.01" name="amount"
        value="<?php echo htmlspecialchars($_POST['amount'] ?? $donation['amount']); ?>" required>

    <button type="submit" class="action-button">Update Donation</button>

    <a href="manage_donations.php" class="secondary-button">Cancel</a>

</form>

</body>
</html>