<?php
require '../db.php';

$error_message = "";

if (isset($_GET['error'])) {
    if ($_GET['error'] == "missing") {
        $error_message = "All fields are required.";
    } elseif ($_GET['error'] == "capacity") {
        $error_message = "Volunteer and customer capacities must be greater than 0.";
    } elseif ($_GET['error'] == "date") {
        $error_message = "Session date cannot be in the past.";
    } elseif ($_GET['error'] == "database") {
        $error_message = "The session could not be saved. Please try again.";
    }
}

$stmt = $pdo->query("
    SELECT school_id, name
    FROM school
    ORDER BY name ASC
");

$schools = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Session</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Add Session</h1>

<?php if (!empty($error_message)): ?>
    <p class="error-box"><?php echo htmlspecialchars($error_message); ?></p>
<?php endif; ?>

<form action="insert_session.php" method="POST">

    <label>Session Name:</label>
    <input type="text" name="name" required>

    <label>Date:</label>
    <input type="date" name="date" required>

    <label>School:</label>
    <select name="school_id" required>
        <option value="">Select School</option>

        <?php foreach ($schools as $school): ?>
            <option value="<?php echo htmlspecialchars($school['school_id']); ?>">
                <?php echo htmlspecialchars($school['name']); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Volunteer Capacity:</label>
    <input type="number" name="vol_capacity" min="1" required>

    <label>Customer Capacity:</label>
    <input type="number" name="cust_capacity" min="1" required>

    <button type="submit" class="action-button">Add Session</button>

    <a href="manage_sessions.php" class="secondary-button">Cancel</a>

</form>

</body>
</html>