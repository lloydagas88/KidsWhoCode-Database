<?php
require '../db.php';

$error_message = "";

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
                UPDATE volunteer
                SET
                    name = :name,
                    contact = :contact
                WHERE volunteer_id = :volunteer_id
            ");

            $update->execute([
                ':name' => $name,
                ':contact' => $contact,
                ':volunteer_id' => $volunteer_id
            ]);

            header("Location: manage_volunteers.php");
            exit;

        } catch (PDOException $e) {
            $error_message = "The volunteer record could not be updated. Please try again.";
        }

    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Volunteer</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Edit Volunteer</h1>

<?php if (!empty($error_message)): ?>
    <p class="error-box"><?php echo htmlspecialchars($error_message); ?></p>
<?php endif; ?>

<form method="POST">

    <label>Name:</label>
    <input type="text" name="name"
        value="<?php echo htmlspecialchars($_POST['name'] ?? $volunteer['name']); ?>" required>

    <label>Contact:</label>
    <input type="text" name="contact"
        value="<?php echo htmlspecialchars($_POST['contact'] ?? $volunteer['contact']); ?>" required>

    <button type="submit" class="action-button">Update Volunteer</button>

    <a href="manage_volunteers.php" class="secondary-button">Cancel</a>

</form>

</body>
</html>