<?php
require '../db.php';

if (!isset($_GET['id'])) {
    die("Volunteer ID is required.");
}

$volunteer_id = $_GET['id'];

$stmt = $pdo->prepare("
    SELECT *
    FROM volunteer
    WHERE volunteer_id = :volunteer_id
");

$stmt->execute([
    ':volunteer_id' => $volunteer_id
]);

$volunteer = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$volunteer) {
    die("Volunteer not found.");
}
// Only delete the record after the user confirms the action
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $delete = $pdo->prepare("
            DELETE FROM volunteer
            WHERE volunteer_id = :volunteer_id
        ");

        $delete->execute([
            ':volunteer_id' => $volunteer_id
        ]);

        header("Location: manage_volunteers.php");
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        echo "Unable to delete the volunteer. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Delete Volunteer</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Delete Volunteer</h1>

<p class="summary-box">
    Are you sure you want to delete this volunteer?
</p>

<table class="report-table">
    <tr>
        <th>Volunteer ID</th>
        <th>Name</th>
        <th>Contact</th>
    </tr>
    <tr>
        <td><?php echo htmlspecialchars($volunteer['volunteer_id']); ?></td>
        <td><?php echo htmlspecialchars($volunteer['name']); ?></td>
        <td><?php echo htmlspecialchars($volunteer['contact']); ?></td>
    </tr>
</table>

<form method="POST">
    <button type="submit" class="delete-button">Confirm Delete</button>
    <a href="manage_volunteers.php" class="secondary-button">Cancel</a>
</form>

</body>
</html>
