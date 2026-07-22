<?php
require '../db.php';

$error_message = "";

if (!isset($_GET['id'])) {
    die("Session ID is required.");
}

$session_id = $_GET['id'];

$stmt = $pdo->prepare("
    SELECT 
        s.session_id,
        s.name AS session_name,
        s.date,
        sc.name AS school_name,
        s.vol_capacity,
        s.cust_capacity
    FROM session s
    INNER JOIN school sc ON s.school_id = sc.school_id
    WHERE s.session_id = :session_id
");

$stmt->execute([
    ':session_id' => $session_id
]);

$session = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$session) {
    die("Session not found.");
}
// Only delete the record after the user confirms the action
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $delete = $pdo->prepare("
            DELETE FROM session
            WHERE session_id = :session_id
        ");

        $delete->execute([
            ':session_id' => $session_id
        ]);

        header("Location: manage_sessions.php");
        exit;

    } catch (PDOException $e) {
        $error_message = "This session cannot be deleted because there are records linked to it.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Delete Session</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Delete Session</h1>

<?php if (!empty($error_message)): ?>
    <p class="error-box"><?php echo htmlspecialchars($error_message); ?></p>
<?php endif; ?>

<p class="summary-box">
    Are you sure you want to delete this session?
</p>

<table class="report-table">
    <tr>
        <th>Session ID</th>
        <th>Session Name</th>
        <th>Date</th>
        <th>School</th>
        <th>Volunteer Capacity</th>
        <th>Customer Capacity</th>
    </tr>
    <tr>
        <td><?php echo htmlspecialchars($session['session_id']); ?></td>
        <td><?php echo htmlspecialchars($session['session_name']); ?></td>
        <td><?php echo htmlspecialchars($session['date']); ?></td>
        <td><?php echo htmlspecialchars($session['school_name']); ?></td>
        <td><?php echo htmlspecialchars($session['vol_capacity']); ?></td>
        <td><?php echo htmlspecialchars($session['cust_capacity']); ?></td>
    </tr>
</table>

<form method="POST">
    <button type="submit" class="delete-button">Confirm Delete</button>
    <a href="manage_sessions.php" class="secondary-button">Cancel</a>
</form>

</body>
</html>