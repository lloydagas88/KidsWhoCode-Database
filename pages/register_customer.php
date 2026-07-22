<?php
require '../db.php';

$error_message = "";

if (isset($_GET['error'])) {
    if ($_GET['error'] == "duplicate") {
        $error_message = "This customer is already registered for this session.";
    } elseif ($_GET['error'] == "capacity") {
        $error_message = "This session is full. No more customers can be registered.";
    } elseif ($_GET['error'] == "missing") {
        $error_message = "Customer and session are required.";
    }
}

$stmtCustomers = $pdo->query("
    SELECT customer_id, name
    FROM customer
    ORDER BY name ASC
");

$customers = $stmtCustomers->fetchAll(PDO::FETCH_ASSOC);

$stmtSessions = $pdo->query("
    SELECT session_id, name, date
    FROM session
    ORDER BY date ASC
");

$sessions = $stmtSessions->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Register Customer to Session</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Register Customer to Session</h1>

<?php if (!empty($error_message)): ?>
    <p class="error-box"><?php echo htmlspecialchars($error_message); ?></p>
<?php endif; ?>

<a href="../index.php" class="secondary-button">
    Back to Dashboard
</a>

<form action="process_customer_registration.php" method="POST">

    <label>Customer:</label>
    <select name="customer_id" required>
        <option value="">Select Customer</option>

        <?php foreach ($customers as $customer): ?>
            <option value="<?php echo htmlspecialchars($customer['customer_id']); ?>">
                <?php echo htmlspecialchars($customer['name']); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Session:</label>
    <select name="session_id" required>
        <option value="">Select Session</option>

        <?php foreach ($sessions as $session): ?>
            <option value="<?php echo htmlspecialchars($session['session_id']); ?>">
                <?php echo htmlspecialchars($session['name'] . ' - ' . $session['date']); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit" class="action-button">
        Register Customer
    </button>

    <a href="../index.php" class="secondary-button">
        Cancel
    </a>

</form>

</body>
</html>