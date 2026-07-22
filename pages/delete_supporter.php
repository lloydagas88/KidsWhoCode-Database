<?php
require '../db.php';

if (!isset($_GET['id'])) {
    die("Supporter ID is required.");
}

$supporter_id = $_GET['id'];

$stmt = $pdo->prepare("
    SELECT *
    FROM supporter
    WHERE supporter_id = :supporter_id
");

$stmt->execute([
    ':supporter_id' => $supporter_id
]);

$supporter = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$supporter) {
    die("Supporter not found.");
}
// Only delete the record after the user confirms the action
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {

        $delete = $pdo->prepare("
            DELETE FROM supporter
            WHERE supporter_id = :supporter_id
        ");

        $delete->execute([
            ':supporter_id' => $supporter_id
        ]);

        header("Location: manage_supporters.php");
        exit;
    // Prevent deletion when donation records are linked to the supporter
    } catch (PDOException $e) {
    $error_message = "This supporter cannot be deleted because they have donation records linked to them.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Delete Supporter</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Delete Supporter</h1>

<?php if (!empty($error_message)): ?>
    <p class="error-box"><?php echo htmlspecialchars($error_message); ?></p>
<?php endif; ?>

<p class="summary-box">
    Are you sure you want to delete this supporter?
</p>

<table class="report-table">
    <tr>
        <th>Supporter ID</th>
        <th>Name</th>
        <th>Contact</th>
    </tr>
    <tr>
        <td><?php echo htmlspecialchars($supporter['supporter_id']); ?></td>
        <td><?php echo htmlspecialchars($supporter['name']); ?></td>
        <td><?php echo htmlspecialchars($supporter['contact']); ?></td>
    </tr>
</table>

<form method="POST">
    <button type="submit" class="delete-button">Confirm Delete</button>
    <a href="manage_supporters.php" class="secondary-button">Cancel</a>
</form>

</body>
</html>