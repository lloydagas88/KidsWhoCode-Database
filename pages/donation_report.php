<?php
require '../db.php';

$supporter_filter = $_GET['supporter_id'] ?? '';
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';

$stmtSupporters = $pdo->query("
    SELECT supporter_id, name 
    FROM supporter 
    ORDER BY name ASC
");
$supporters = $stmtSupporters->fetchAll(PDO::FETCH_ASSOC);
// Retrieve donation records based on the selected filters
$sql = "
    SELECT
        d.donation_id,
        s.name AS supporter_name,
        s.contact,
        d.date,
        d.amount
    FROM donation d
    INNER JOIN supporter s ON d.supporter_id = s.supporter_id
    WHERE 1 = 1
";

$params = [];

if (!empty($supporter_filter)) {
    $sql .= " AND d.supporter_id = :supporter_id";
    $params[':supporter_id'] = $supporter_filter;
}

if (!empty($start_date)) {
    $sql .= " AND d.date >= :start_date";
    $params[':start_date'] = $start_date;
}

if (!empty($end_date)) {
    $sql .= " AND d.date <= :end_date";
    $params[':end_date'] = $end_date;
}

$sql .= " ORDER BY d.date DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$donations = $stmt->fetchAll(PDO::FETCH_ASSOC);
// Calculate the total value of the donations shown
$total = 0;
foreach ($donations as $donation) {
    $total += $donation['amount'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Donation Report</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Donation Report</h1>

<a href="../index.php" class="secondary-button">
    Back to Dashboard
</a>

<form method="GET" class="report-filter-form">

    <div class="filter-group">
        <label>Supporter:</label>

        <select name="supporter_id">

            <option value="">All Supporters</option>

            <?php foreach ($supporters as $supporter): ?>

                <option
                    value="<?php echo htmlspecialchars($supporter['supporter_id']); ?>"

                    <?php
                    if (
                        isset($_GET['supporter_id']) &&
                        $_GET['supporter_id'] == $supporter['supporter_id']
                    ) {
                        echo 'selected';
                    }
                    ?>
                >

                    <?php echo htmlspecialchars($supporter['name']); ?>

                </option>

            <?php endforeach; ?>

        </select>
    </div>

    <div class="filter-group">
        <label>Start Date:</label>

        <input
            type="date"
            name="start_date"
            value="<?php echo htmlspecialchars($start_date ?? ''); ?>"
        >
    </div>

    <div class="filter-group">
        <label>End Date:</label>

        <input
            type="date"
            name="end_date"
            value="<?php echo htmlspecialchars($end_date ?? ''); ?>"
        >
    </div>

    <div class="filter-group">
        <button type="submit" class="action-button">
            Apply Filter
        </button>
    </div>

</form>

<p class="summary-box">
    Total Donations Shown: £<?php echo htmlspecialchars(number_format($total, 2)); ?>
</p>

<?php if (count($donations) > 0): ?>
<table class="report-table">
    <tr>
        <th>Donation ID</th>
        <th>Supporter Name</th>
        <th>Contact</th>
        <th>Date</th>
        <th>Amount</th>
    </tr>

    <?php foreach ($donations as $donation): ?>
    <tr>
        <td><?php echo htmlspecialchars($donation['donation_id']); ?></td>
        <td><?php echo htmlspecialchars($donation['supporter_name']); ?></td>
        <td><?php echo htmlspecialchars($donation['contact']); ?></td>
        <td><?php echo htmlspecialchars($donation['date']); ?></td>
        <td>£<?php echo htmlspecialchars(number_format($donation['amount'], 2)); ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php else: ?>
    <p class="summary-box">No donations match the selected filters.</p>
<?php endif; ?>

</body>
</html>