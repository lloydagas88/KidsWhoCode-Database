<?php
require '../db.php';

$error_message = "";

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

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $contact = trim($_POST['contact']);

    // Validate required fields before updating the record
    if (empty($name) || empty($contact)) {
        $error_message = "Name and contact are required.";
    } elseif (!preg_match("/^[a-zA-Z\s'-]{2,100}$/", $name)) {
        $error_message = "Name must only contain letters, spaces, apostrophes or hyphens.";
    } elseif (!preg_match("/^(\+44\d{10}|07\d{9}|01\d{8,9}|02\d{8,9})$/", $contact)) {
        $error_message = "Contact number must be a valid UK mobile or landline number.";
    } else {

        try {
            $update = $pdo->prepare("
                UPDATE supporter
                SET
                    name = :name,
                    contact = :contact
                WHERE supporter_id = :supporter_id
            ");

            $update->execute([
                ':name' => $name,
                ':contact' => $contact,
                ':supporter_id' => $supporter_id
            ]);

            header("Location: manage_supporters.php");
            exit;

        } catch (PDOException $e) {
            $error_message = "The supporter record could not be updated. Please try again.";
        }

    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Supporter</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Edit Supporter</h1>

<?php if (!empty($error_message)): ?>
    <p class="error-box"><?php echo htmlspecialchars($error_message); ?></p>
<?php endif; ?>

<form method="POST">

    <label>Name:</label>
    <input type="text" name="name"
        value="<?php echo htmlspecialchars($_POST['name'] ?? $supporter['name']); ?>" required>

    <label>Contact:</label>
    <input type="text" name="contact"
        value="<?php echo htmlspecialchars($_POST['contact'] ?? $supporter['contact']); ?>" required>

    <button type="submit" class="action-button">Update Supporter</button>

    <a href="manage_supporters.php" class="secondary-button">Cancel</a>

</form>

</body>
</html>