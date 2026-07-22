<?php
require '../db.php';

$error_message = "";

if (!isset($_GET['id'])) {
    die("Customer ID is required.");
}

$customer_id = $_GET['id'];

$stmt = $pdo->prepare("
    SELECT *
    FROM customer
    WHERE customer_id = :customer_id
");

$stmt->execute([
    ':customer_id' => $customer_id
]);

$customer = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$customer) {
    die("Customer not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $contact = trim($_POST['contact']);
    $medical = trim($_POST['medical']);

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
                UPDATE customer
                SET
                    name = :name,
                    contact = :contact,
                    medical = :medical
                WHERE customer_id = :customer_id
            ");

            $update->execute([
                ':name' => $name,
                ':contact' => $contact,
                ':medical' => $medical !== '' ? $medical : null,
                ':customer_id' => $customer_id
            ]);

            header("Location: manage_customers.php");
            exit;

        } catch (PDOException $e) {
            $error_message = "The customer record could not be updated. Please try again.";
        }

    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Customer</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Edit Customer</h1>

<?php if (!empty($error_message)): ?>
    <p class="error-box"><?php echo htmlspecialchars($error_message); ?></p>
<?php endif; ?>

<form method="POST">

    <label>Name:</label>
    <input type="text" name="name"
        value="<?php echo htmlspecialchars($_POST['name'] ?? $customer['name']); ?>" required>

    <label>Contact:</label>
    <input type="text" name="contact"
        value="<?php echo htmlspecialchars($_POST['contact'] ?? $customer['contact']); ?>" required>

    <label>Medical Information:</label>
    <textarea name="medical"><?php echo htmlspecialchars($_POST['medical'] ?? $customer['medical']); ?></textarea>

    <button type="submit" class="action-button">Update Customer</button>

    <a href="manage_customers.php" class="secondary-button">
        Cancel
    </a>

</form>

</body>
</html>