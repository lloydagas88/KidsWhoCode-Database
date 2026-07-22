<?php
require 'db.php';

$totalCustomers = $pdo->query("SELECT COUNT(*) FROM customer")->fetchColumn();
$totalVolunteers = $pdo->query("SELECT COUNT(*) FROM volunteer")->fetchColumn();
$totalSessions = $pdo->query("SELECT COUNT(*) FROM session")->fetchColumn();
$totalDonations = $pdo->query("SELECT IFNULL(SUM(amount), 0) FROM donation")->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>KidsWhoCode Admin Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<h1>KidsWhoCode Admin Dashboard</h1>

<p class="summary-box">
    Use this dashboard to manage code jam sessions, customer records, volunteers, supporters, donations and reports.
</p>

<div class="stats-grid">

    <div class="stat-card">
        <h2><?php echo $totalCustomers; ?></h2>
        <p>Customers</p>
    </div>

    <div class="stat-card">
        <h2><?php echo $totalVolunteers; ?></h2>
        <p>Volunteers</p>
    </div>

    <div class="stat-card">
        <h2><?php echo $totalSessions; ?></h2>
        <p>Sessions</p>
    </div>

    <div class="stat-card">
        <h2>£<?php echo number_format($totalDonations, 2); ?></h2>
        <p>Total Donations</p>
    </div>

</div>

<div class="dashboard-grid">

    <div class="dashboard-card">
        <h2>Manage Records</h2>
        <a href="pages/manage_customers.php">Manage Customers</a>
        <a href="pages/manage_volunteers.php">Manage Volunteers</a>
        <a href="pages/manage_supporters.php">Manage Supporters</a>
        <a href="pages/manage_sessions.php">Manage Sessions</a>
        <a href="pages/manage_schools.php">Manage Schools</a>
        <a href="pages/manage_donations.php">Manage Donations</a>
    </div>

    <div class="dashboard-card">
        <h2>Session Operations</h2>
        <a href="pages/register_customer.php">Register Customer to Session</a>
        <a href="pages/assign_volunteer.php">Assign Volunteer to Session</a>
        <a href="pages/session_register.php">Session Attendance and Participants</a>
    </div>

    <div class="dashboard-card">
        <h2>Reports</h2>
        <a href="pages/session_spaces.php">Session Capacity Report</a>
        <a href="pages/volunteer_report.php">Volunteer Report</a>
        <a href="pages/donation_report.php">Donation Report</a>
        <a href="pages/view_sessions.php">View Sessions Report</a>
    </div>

</div>

</body>
</html>