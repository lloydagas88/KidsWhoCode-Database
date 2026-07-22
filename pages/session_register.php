<?php
require '../db.php';

$selected_session_id = $_GET['session_id'] ?? '';
$participant_filter = $_GET['participant_filter'] ?? 'all';

$stmtSessions = $pdo->query("
    SELECT session_id, name, date
    FROM session
    ORDER BY date ASC
");

$sessions = $stmtSessions->fetchAll(PDO::FETCH_ASSOC);

$customers = [];
$volunteers = [];
// Retrieve registered customers for the selected session
if (!empty($selected_session_id)) {
    if ($participant_filter == 'all' || $participant_filter == 'customers') {
        $stmtCustomers = $pdo->prepare("
            SELECT
                c.customer_id,
                c.name AS customer_name,
                c.contact,
                c.medical,
                cs.attended
            FROM customersession cs
            INNER JOIN customer c ON cs.customer_id = c.customer_id
            WHERE cs.session_id = :session_id
            ORDER BY c.name ASC
        ");

        $stmtCustomers->execute([
            ':session_id' => $selected_session_id
        ]);

        $customers = $stmtCustomers->fetchAll(PDO::FETCH_ASSOC);
    }
    // Retrieve assigned volunteers for the selected session
    if ($participant_filter == 'all' || $participant_filter == 'volunteers') {
        $stmtVolunteers = $pdo->prepare("
            SELECT
                v.volunteer_id,
                v.name AS volunteer_name,
                v.contact,
                vs.attended
            FROM volunteersession vs
            INNER JOIN volunteer v ON vs.volunteer_id = v.volunteer_id
            WHERE vs.session_id = :session_id
            ORDER BY v.name ASC
        ");

        $stmtVolunteers->execute([
            ':session_id' => $selected_session_id
        ]);

        $volunteers = $stmtVolunteers->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Session Attendance and Participants</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Session Attendance and Participants</h1>

<a href="../index.php" class="secondary-button">Back to Dashboard</a>

<form method="GET" action="session_register.php" class="report-filter-form">

    <div class="filter-group">
        <label>Select Session:</label>
        <select name="session_id" required>
            <option value="">Select Session</option>

            <?php foreach ($sessions as $session): ?>
                <option value="<?php echo htmlspecialchars($session['session_id']); ?>"
                    <?php if ($selected_session_id == $session['session_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($session['name'] . ' - ' . $session['date']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="filter-group">
        <label>View:</label>
        <select name="participant_filter">
            <option value="all" <?php if ($participant_filter == 'all') echo 'selected'; ?>>All Participants</option>
            <option value="customers" <?php if ($participant_filter == 'customers') echo 'selected'; ?>>Customers Only</option>
            <option value="volunteers" <?php if ($participant_filter == 'volunteers') echo 'selected'; ?>>Volunteers Only</option>
        </select>
    </div>

    <div class="filter-group">
        <button type="submit" class="action-button">Apply Filter</button>
    </div>

</form>

<?php if (!empty($selected_session_id)): ?>

    <?php if ($participant_filter == 'all' || $participant_filter == 'customers'): ?>

        <h2>Registered Customers</h2>

        <?php if (count($customers) > 0): ?>

            <form method="POST" action="update_register.php" class="register-form">

                <input type="hidden" name="session_id" value="<?php echo htmlspecialchars($selected_session_id); ?>">

                <table class="report-table">
                    <tr>
                        <th>Customer ID</th>
                        <th>Customer Name</th>
                        <th>Contact</th>
                        <th>Medical Information</th>
                        <th>Attended</th>
                        <th>Action</th>
                    </tr>

                    <?php foreach ($customers as $customer): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($customer['customer_id']); ?></td>
                        <td><?php echo htmlspecialchars($customer['customer_name']); ?></td>
                        <td><?php echo htmlspecialchars($customer['contact']); ?></td>
                        <td><?php echo htmlspecialchars($customer['medical'] ?? 'None recorded'); ?></td>
                        <td>
                            <select name="attendance[<?php echo htmlspecialchars($customer['customer_id']); ?>]">
                                <option value="0" <?php if ($customer['attended'] == 0) echo 'selected'; ?>>No</option>
                                <option value="1" <?php if ($customer['attended'] == 1) echo 'selected'; ?>>Yes</option>
                            </select>
                        </td>
                        <td>
                            <a class="table-action delete-action"
                               href="remove_customer_session.php?customer_id=<?php echo htmlspecialchars($customer['customer_id']); ?>&session_id=<?php echo htmlspecialchars($selected_session_id); ?>">
                                Remove
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                </table>

                <button type="submit" class="action-button">Update Customer Attendance</button>

            </form>

        <?php else: ?>

            <p class="summary-box">No customers are currently registered for this session.</p>

        <?php endif; ?>

    <?php endif; ?>

    <?php if ($participant_filter == 'all' || $participant_filter == 'volunteers'): ?>

        <h2>Assigned Volunteers</h2>

        <?php if (count($volunteers) > 0): ?>

            <form method="POST" action="update_volunteer_attendance.php" class="register-form">

                <input type="hidden" name="session_id" value="<?php echo htmlspecialchars($selected_session_id); ?>">

                <table class="report-table">
                    <tr>
                        <th>Volunteer ID</th>
                        <th>Volunteer Name</th>
                        <th>Contact</th>
                        <th>Attended</th>
                        <th>Action</th>
                    </tr>

                    <?php foreach ($volunteers as $volunteer): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($volunteer['volunteer_id']); ?></td>
                        <td><?php echo htmlspecialchars($volunteer['volunteer_name']); ?></td>
                        <td><?php echo htmlspecialchars($volunteer['contact']); ?></td>
                        <td>
                            <select name="attendance[<?php echo htmlspecialchars($volunteer['volunteer_id']); ?>]">
                                <option value="0" <?php if ($volunteer['attended'] == 0) echo 'selected'; ?>>No</option>
                                <option value="1" <?php if ($volunteer['attended'] == 1) echo 'selected'; ?>>Yes</option>
                            </select>
                        </td>
                        <td>
                            <a class="table-action delete-action"
                               href="remove_volunteer_session.php?volunteer_id=<?php echo htmlspecialchars($volunteer['volunteer_id']); ?>&session_id=<?php echo htmlspecialchars($selected_session_id); ?>">
                                Remove
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                </table>

                <button type="submit" class="action-button">Update Volunteer Attendance</button>

            </form>

        <?php else: ?>

            <p class="summary-box">No volunteers are currently assigned to this session.</p>

        <?php endif; ?>

    <?php endif; ?>

<?php endif; ?>

</body>
</html>