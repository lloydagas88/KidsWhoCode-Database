<?php
require '../db.php';

$error_message = "";

if (isset($_GET['error'])) {
    if ($_GET['error'] == "duplicate") {
        $error_message = "This volunteer is already assigned to this session.";
    } elseif ($_GET['error'] == "capacity") {
        $error_message = "This session already has the maximum number of volunteers assigned.";
    }
}

$stmtVolunteers = $pdo->query("
    SELECT volunteer_id, name
    FROM volunteer
    ORDER BY name ASC
");

$volunteers = $stmtVolunteers->fetchAll(PDO::FETCH_ASSOC);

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
    <title>Assign Volunteer to Session</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Assign Volunteer to Session</h1>

<?php if (!empty($error_message)): ?>
    <p class="error-box"><?php echo htmlspecialchars($error_message); ?></p>
<?php endif; ?>

<a href="../index.php" class="secondary-button">
    Back to Dashboard
</a>

<form action="process_volunteer_assignment.php" method="POST">

    <label>Volunteer:</label>
    <select name="volunteer_id" required>
        <option value="">Select Volunteer</option>

        <?php foreach ($volunteers as $volunteer): ?>
            <option value="<?php echo htmlspecialchars($volunteer['volunteer_id']); ?>">
                <?php echo htmlspecialchars($volunteer['name']); ?>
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
        Assign Volunteer
    </button>

    <a href="../index.php" class="secondary-button">
        Cancel
    </a>

</form>

</body>
</html>