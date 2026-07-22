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

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $contact = trim($_POST['contact']);
    $location = trim($_POST['location']);

    // Validate required fields before updating the record
    if (empty($name) || empty($contact) || empty($location)) {
        $error_message = "School name, contact and location are required.";
    } elseif (!preg_match("/^(\+44\d{10}|07\d{9}|01\d{8,9}|02\d{8,9})$/", $contact)) {
        $error_message = "Contact number must be a valid UK mobile or landline number.";
    } else {

        try {
            $update = $pdo->prepare("
                UPDATE school
                SET
                    name = :name,
                    contact = :contact,
                    location = :location
                WHERE school_id = :school_id
            ");

            $update->execute([
                ':name' => $name,
                ':contact' => $contact,
                ':location' => $location,
                ':school_id' => $school_id
            ]);

            header("Location: manage_schools.php");
            exit;

        } catch (PDOException $e) {
            $error_message = "The school record could not be updated. Please try again.";
        }

    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit School</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Edit School</h1>

<?php if (!empty($error_message)): ?>
    <p class="error-box"><?php echo htmlspecialchars($error_message); ?></p>
<?php endif; ?>

<form method="POST">

    <label>School Name:</label>
    <input type="text" name="name"
        value="<?php echo htmlspecialchars($_POST['name'] ?? $school['name']); ?>" required>

    <label>Contact:</label>
    <input type="text" name="contact"
        value="<?php echo htmlspecialchars($_POST['contact'] ?? $school['contact']); ?>" required>

    <label>Location:</label>
    <textarea name="location" required><?php echo htmlspecialchars($_POST['location'] ?? $school['location']); ?></textarea>

    <button type="submit" class="action-button">Update School</button>

    <a href="manage_schools.php" class="secondary-button">Cancel</a>

</form>

</body>
</html>