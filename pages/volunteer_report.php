<?php
require '../db.php';
// Generate volunteer participation statistics including attendance totals
$sql = "
    SELECT
        v.volunteer_id,
        v.name AS volunteer_name,
        v.contact,
        COUNT(vs.session_id) AS sessions_assigned,
        SUM(CASE WHEN vs.attended = 1 THEN 1 ELSE 0 END) AS sessions_attended
    FROM volunteer v
    LEFT JOIN volunteersession vs ON v.volunteer_id = vs.volunteer_id
    GROUP BY v.volunteer_id, v.name, v.contact
    ORDER BY sessions_assigned DESC, sessions_attended DESC, v.name ASC
";

$stmt = $pdo->query($sql);
$volunteers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Volunteer Report</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Volunteer Report</h1>

<a href="../index.php" class="secondary-button">Back to Dashboard</a>

<table class="report-table">
    <tr>
        <th>Volunteer ID</th>
        <th>Volunteer Name</th>
        <th>Contact</th>
        <th>Sessions Assigned</th>
        <th>Sessions Attended</th>
    </tr>

    <?php foreach ($volunteers as $volunteer): ?>
    <tr>
        <td><?php echo htmlspecialchars($volunteer['volunteer_id']); ?></td>
        <td><?php echo htmlspecialchars($volunteer['volunteer_name']); ?></td>
        <td><?php echo htmlspecialchars($volunteer['contact']); ?></td>
        <td><?php echo htmlspecialchars($volunteer['sessions_assigned']); ?></td>
        <td><?php echo htmlspecialchars($volunteer['sessions_attended']); ?></td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>