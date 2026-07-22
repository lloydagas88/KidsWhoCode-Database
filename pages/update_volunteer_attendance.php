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
            UPDATE volunteersession
            SET attended = :attended
            WHERE volunteer_id = :volunteer_id
            AND session_id = :session_id
        ");
        // Update attendance status for each assigned volunteer
        foreach ($attendance as $volunteer_id => $attended) {
            $stmt->execute([
                ':attended' => $attended,
                ':volunteer_id' => $volunteer_id,
                ':session_id' => $session_id
            ]);
        }

        header("Location: session_register.php?session_id=" . urlencode($session_id) . "&participant_filter=volunteers");
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        echo "Unable to update volunteer attendance. Please try again.";
    }
}
?>
