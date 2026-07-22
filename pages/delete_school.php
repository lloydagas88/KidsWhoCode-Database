<?php
require '../db.php';

$error_message = "";

if (!isset($_GET['id'])) {
    die("School ID is required.");
}

$school_id = $_GET['id'];

$stmt = $pdo->prepare("
    SELECT *
    FROM school
    WHERE school_id = :school_id
");

$stmt->execute([
    ':school_id' => $school_id
]);

$school = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$school) {
    die("School not found.");
}
// Only delete the record after the user confirms the action
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    try {

        $delete = $pdo->prepare("
            DELETE FROM school
            WHERE school_id = :school_id
        ");

        $delete->execute([
            ':school_id' => $school_id
        ]);

        header("Location: manage_schools.php");
        exit;
    // Prevent deletion when sessions are linked to the school
    } catch (PDOException $e) {
        $error_message = "This school cannot be deleted because sessions are linked to it.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Delete School</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Delete School</h1>

<?php if (!empty($error_message)): ?>
    <p class="error-box"><?php echo htmlspecialchars($error_message); ?></p>
<?php endif; ?>

<p class="summary-box">
    Are you sure you want to delete this school?
</p>

<table class="report-table">
    <tr>
        <th>School ID</th>
        <th>Name</th>
        <th>Contact</th>
        <th>Location</th>
    </tr>

    <tr>
        <td><?php echo htmlspecialchars($school['school_id']); ?></td>
        <td><?php echo htmlspecialchars($school['name']); ?></td>
        <td><?php echo htmlspecialchars($school['contact']); ?></td>
        <td><?php echo htmlspecialchars($school['location']); ?></td>
    </tr>
</table>

<form method="POST">
    <button type="submit" class="delete-button">Confirm Delete</button>
    <a href="manage_schools.php" class="secondary-button">Cancel</a>
</form>

</body>
</html>