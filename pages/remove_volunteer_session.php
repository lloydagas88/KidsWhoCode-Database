<?php
require '../db.php';

if (!isset($_GET['volunteer_id']) || !isset($_GET['session_id'])) {
    die("Volunteer and session are required.");
}

$volunteer_id = $_GET['volunteer_id'];
$session_id = $_GET['session_id'];

$stmt = $pdo->prepare("
    SELECT
        v.volunteer_id,
        v.name AS volunteer_name,
        s.session_id,
        s.name AS session_name,
        s.date
    FROM volunteersession vs
    INNER JOIN volunteer v ON vs.volunteer_id = v.volunteer_id
    INNER JOIN session s ON vs.session_id = s.session_id
    WHERE vs.volunteer_id = :volunteer_id
    AND vs.session_id = :session_id
");

$stmt->execute([
    ':volunteer_id' => $volunteer_id,
    ':session_id' => $session_id
]);

$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$record) {
    die("Volunteer assignment record not found.");
}
// Remove the volunteer assignment from the selected session
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $delete = $pdo->prepare("
        DELETE FROM volunteersession
        WHERE volunteer_id = :volunteer_id
        AND session_id = :session_id
    ");

    $delete->execute([
        ':volunteer_id' => $volunteer_id,
        ':session_id' => $session_id
    ]);

    header("Location: session_register.php?session_id=" . urlencode($session_id) . "&participant_filter=volunteers");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Remove Volunteer from Session</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Remove Volunteer from Session</h1>

<p class="summary-box">
    Are you sure you want to remove this volunteer from the selected session?
</p>

<table class="report-table">
    <tr>
        <th>Volunteer ID</th>
        <th>Volunteer Name</th>
        <th>Session ID</th>
        <th>Session Name</th>
        <th>Date</th>
    </tr>
    <tr>
        <td><?php echo htmlspecialchars($record['volunteer_id']); ?></td>
        <td><?php echo htmlspecialchars($record['volunteer_name']); ?></td>
        <td><?php echo htmlspecialchars($record['session_id']); ?></td>
        <td><?php echo htmlspecialchars($record['session_name']); ?></td>
        <td><?php echo htmlspecialchars($record['date']); ?></td>
    </tr>
</table>

<form method="POST" class="confirm-form">
    <button type="submit" class="delete-button">Confirm Remove</button>
    <a href="session_register.php?session_id=<?php echo htmlspecialchars($session_id); ?>&participant_filter=volunteers" class="secondary-button">Cancel</a>
</form>

</body>
</html>