<?php
$error_message = "";

if (isset($_GET['error'])) {
    if ($_GET['error'] == "missing") {
        $error_message = "Name and contact are required.";
    } elseif ($_GET['error'] == "name") {
        $error_message = "Name must only contain letters, spaces, apostrophes or hyphens.";
    } elseif ($_GET['error'] == "contact") {
        $error_message = "Contact number must be a valid UK mobile or landline number.";
    } elseif ($_GET['error'] == "database") {
        $error_message = "The volunteer could not be saved. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Volunteer</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Add Volunteer</h1>

<?php if (!empty($error_message)): ?>
    <p class="error-box"><?php echo htmlspecialchars($error_message); ?></p>
<?php endif; ?>

<form action="insert_volunteer.php" method="POST">

    <label>Name:</label>
    <input type="text" name="name" required>

    <label>Contact:</label>
    <input type="text" name="contact" required>

    <button type="submit" class="action-button">Add Volunteer</button>

    <a href="manage_volunteers.php" class="secondary-button">Cancel</a>

</form>

</body>
</html>