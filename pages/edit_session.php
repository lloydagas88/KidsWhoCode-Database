<?php
require '../db.php';

$error_message = "";

if (!isset($_GET['id'])) {
    die("Session ID is required.");
}

$session_id = $_GET['id'];

$stmtSchools = $pdo->query("
    SELECT school_id, name
    FROM school
    ORDER BY name ASC
");

$schools = $stmtSchools->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("
    SELECT *
    FROM session
    WHERE session_id = :session_id
");

$stmt->execute([
    ':session_id' => $session_id
]);

$session = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$session) {
    die("Session not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $date = $_POST['date'];
    $school_id = $_POST['school_id'];
    $vol_capacity = $_POST['vol_capacity'];
    $cust_capacity = $_POST['cust_capacity'];

    // Validate required fields before updating the record
    if (empty($name) || empty($date) || empty($school_id) || empty($vol_capacity) || empty($cust_capacity)) {
        $error_message = "All fields are required.";
    } elseif ($vol_capacity <= 0 || $cust_capacity <= 0) {
        $error_message = "Volunteer and customer capacities must be greater than 0.";
    } elseif ($date < date("Y-m-d")) {
        $error_message = "Session date cannot be in the past.";
    } else {

        try {
            $update = $pdo->prepare("
                UPDATE session
                SET
                    name = :name,
                    date = :date,
                    school_id = :school_id,
                    vol_capacity = :vol_capacity,
                    cust_capacity = :cust_capacity
                WHERE session_id = :session_id
            ");

            $update->execute([
                ':name' => $name,
                ':date' => $date,
                ':school_id' => $school_id,
                ':vol_capacity' => $vol_capacity,
                ':cust_capacity' => $cust_capacity,
                ':session_id' => $session_id
            ]);

            header("Location: manage_sessions.php");
            exit;

        } catch (PDOException $e) {
            $error_message = "The session record could not be updated. Please try again.";
        }

    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Session</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>

<h1>Edit Session</h1>

<?php if (!empty($error_message)): ?>
    <p class="error-box"><?php echo htmlspecialchars($error_message); ?></p>
<?php endif; ?>

<form method="POST">

    <label>Session Name:</label>
    <input type="text" name="name"
        value="<?php echo htmlspecialchars($_POST['name'] ?? $session['name']); ?>" required>

    <label>Date:</label>
    <input type="date" name="date"
        value="<?php echo htmlspecialchars($_POST['date'] ?? $session['date']); ?>" required>

    <label>School:</label>
    <select name="school_id" required>
        <?php foreach ($schools as $school): ?>
            <option value="<?php echo htmlspecialchars($school['school_id']); ?>"
                <?php if (($_POST['school_id'] ?? $session['school_id']) == $school['school_id']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($school['name']); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Volunteer Capacity:</label>
    <input type="number" name="vol_capacity" min="1"
        value="<?php echo htmlspecialchars($_POST['vol_capacity'] ?? $session['vol_capacity']); ?>" required>

    <label>Customer Capacity:</label>
    <input type="number" name="cust_capacity" min="1"
        value="<?php echo htmlspecialchars($_POST['cust_capacity'] ?? $session['cust_capacity']); ?>" required>

    <button type="submit" class="action-button">Update Session</button>

    <a href="manage_sessions.php" class="secondary-button">Cancel</a>

</form>

</body>
</html>