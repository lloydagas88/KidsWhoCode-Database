<?php
require '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_id = $_POST['customer_id'];
    $session_id = $_POST['session_id'];
    $attended = $_POST['attended'];

    if ($customer_id === '' || $session_id === '' || $attended === '') {
        die("All fields are required.");
    }

    try {
        $sql = "UPDATE customersession
                SET attended = :attended
                WHERE customer_id = :customer_id AND session_id = :session_id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':attended' => $attended,
            ':customer_id' => $customer_id,
            ':session_id' => $session_id
        ]);

        echo "Attendance updated successfully.";
    } catch (PDOException $e) {
        error_log($e->getMessage());
        echo "Unable to update attendance. Please try again.";
    }
}
?>
