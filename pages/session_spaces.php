<?php
require '../db.php';

$filter = $_GET['filter'] ?? 'all';
// Generate session capacity report showing remaining spaces and assignments
$sql = "
    SELECT
        s.session_id,
        s.name AS session_name,
        s.date,
        s.cust_capacity,
        COUNT(DISTINCT cs.customer_id) AS registered_customers,
        s.cust_capacity - COUNT(DISTINCT cs.customer_id) AS customer_spaces_left,
        s.vol_capacity,
        COUNT(DISTINCT vs.volunteer_id) AS assigned_volunteers,
        s.vol_capacity - COUNT(DISTINCT vs.volunteer_id) AS volunteer_spaces_left
    FROM session s
    LEFT JOIN customersession cs ON s.session_id = cs.session_id
    LEFT JOIN volunteersession vs ON s.session_id = vs.session_id
    GROUP BY s.session_id, s.name, s.date, s.cust_capacity, s.vol_capacity
";

if ($filter === 'customer_spaces') {
    $sql .= " HAVING customer_spaces_left > 0";
} elseif ($filter === 'needs_volunteers') {
    $sql .= " HAVING volunteer_spaces_left > 0";
} elseif ($filter === 'full_sessions') {
    $sql .= " HAVING customer_spaces_left = 0";
}

$sql .= " ORDER BY s.date ASC";

$stmt = $pdo->query($sql);
$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Session Capacity Report</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Session Capacity Report</h1>

<a href="../index.php" class="secondary-button">
    Back to Dashboard
</a>

<form method="GET" action="session_spaces.php" class="report-filter-form">

    <div class="filter-group">
        <label>Filter sessions:</label>

        <select name="filter">
            <option value="all" <?php if ($filter === 'all') echo 'selected'; ?>>All sessions</option>
            <option value="customer_spaces" <?php if ($filter === 'customer_spaces') echo 'selected'; ?>>Sessions with customer spaces</option>
            <option value="needs_volunteers" <?php if ($filter === 'needs_volunteers') echo 'selected'; ?>>Sessions needing volunteers</option>
            <option value="full_sessions" <?php if ($filter === 'full_sessions') echo 'selected'; ?>>Full sessions</option>
        </select>
    </div>

    <div class="filter-group">
        <button type="submit" class="action-button">Apply Filter</button>
    </div>

</form>

<table class="report-table">
    <tr>
        <th>Session ID</th>
        <th>Session Name</th>
        <th>Date</th>
        <th>Customer Capacity</th>
        <th>Registered Customers</th>
        <th>Customer Spaces Left</th>
        <th>Volunteer Capacity</th>
        <th>Assigned Volunteers</th>
        <th>Volunteer Spaces Left</th>
    </tr>

    <?php foreach ($sessions as $session): ?>
    <tr>
        <td><?php echo htmlspecialchars($session['session_id']); ?></td>
        <td><?php echo htmlspecialchars($session['session_name']); ?></td>
        <td><?php echo htmlspecialchars($session['date']); ?></td>
        <td><?php echo htmlspecialchars($session['cust_capacity']); ?></td>
        <td><?php echo htmlspecialchars($session['registered_customers']); ?></td>
        <td><?php echo htmlspecialchars($session['customer_spaces_left']); ?></td>
        <td><?php echo htmlspecialchars($session['vol_capacity']); ?></td>
        <td><?php echo htmlspecialchars($session['assigned_volunteers']); ?></td>
        <td><?php echo htmlspecialchars($session['volunteer_spaces_left']); ?></td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>