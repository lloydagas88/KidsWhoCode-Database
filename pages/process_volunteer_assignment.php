<?php
require '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $volunteer_id = $_POST['volunteer_id'];
    $session_id = $_POST['session_id'];

    if (empty($volunteer_id) || empty($session_id)) {
        header("Location: assign_volunteer.php?error=missing");
        exit;
    }

    try {
        // Prevent assigning the same volunteer to the session more than once
        $checkDuplicate = $pdo->prepare("
            SELECT COUNT(*)
            FROM volunteersession
            WHERE volunteer_id = :volunteer_id
            AND session_id = :session_id
        ");

        $checkDuplicate->execute([
            ':volunteer_id' => $volunteer_id,
            ':session_id' => $session_id
        ]);

        if ($checkDuplicate->fetchColumn() > 0) {
            header("Location: assign_volunteer.php?error=duplicate");
            exit;
        }
        // Check whether the session has reached maximum volunteer capacity
        $checkCapacity = $pdo->prepare("
            SELECT
                s.vol_capacity,
                COUNT(vs.volunteer_id) AS assigned_volunteers
            FROM session s
            LEFT JOIN volunteersession vs ON s.session_id = vs.session_id
            WHERE s.session_id = :session_id
            GROUP BY s.session_id, s.vol_capacity
        ");

        $checkCapacity->execute([
            ':session_id' => $session_id
        ]);

        $capacity = $checkCapacity->fetch(PDO::FETCH_ASSOC);

        if (!$capacity) {
            header("Location: assign_volunteer.php?error=missing");
            exit;
        }

        if ($capacity['assigned_volunteers'] >= $capacity['vol_capacity']) {
            header("Location: assign_volunteer.php?error=capacity");
            exit;
        }
        // Assign the volunteer to the selected session
        $sql = "
            INSERT INTO volunteersession
            (volunteer_id, session_id, attended)
            VALUES
            (:volunteer_id, :session_id, 0)
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':volunteer_id' => $volunteer_id,
            ':session_id' => $session_id
        ]);

        header("Location: session_spaces.php?filter=needs_volunteers");
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        echo "Unable to assign the volunteer. Please try again.";
    }
}
?>
