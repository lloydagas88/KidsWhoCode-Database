<?php
require '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $session_id = $_POST['session_id'];
    $attendance = $_POST['attendance'] ?? [];

    if (empty($session_id)) {
        die("Session is required.");
    }

    try {
        $stmt = $pdo->prepare("
            UPDATE customersession
            SET attended = :attended
            WHERE customer_id = :customer_id
            AND session_id = :session_id
        ");
        // Update attendance status for each registered customer
        foreach ($attendance as $customer_id => $attended) {
            $stmt->execute([
                ':attended' => $attended,
                ':customer_id' => $customer_id,
                ':session_id' => $session_id
            ]);
        }

        header("Location: session_register.php?session_id=" . urlencode($session_id));
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        echo "Unable to update the register. Please try again.";
    }
}
?>
