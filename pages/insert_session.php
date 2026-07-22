<?php
require '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $date = $_POST['date'];
    $school_id = $_POST['school_id'];
    $vol_capacity = $_POST['vol_capacity'];
    $cust_capacity = $_POST['cust_capacity'];

    // Validate required fields before saving the record
    if (
        empty($name) ||
        empty($date) ||
        empty($school_id) ||
        empty($vol_capacity) ||
        empty($cust_capacity)
    ) {
        header("Location: add_session.php?error=missing");
        exit;
    }

    // Check that capacity values are valid
    if ($vol_capacity <= 0 || $cust_capacity <= 0) {
        header("Location: add_session.php?error=capacity");
        exit;
    }

    // Prevent sessions from being created in the past
    $current_date = date("Y-m-d");

    if ($date < $current_date) {
        header("Location: add_session.php?error=date");
        exit;
    }

    try {
        $sql = "
            INSERT INTO session
            (name, date, school_id, vol_capacity, cust_capacity)
            VALUES
            (:name, :date, :school_id, :vol_capacity, :cust_capacity)
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':name' => $name,
            ':date' => $date,
            ':school_id' => $school_id,
            ':vol_capacity' => $vol_capacity,
            ':cust_capacity' => $cust_capacity
        ]);

        header("Location: manage_sessions.php");
        exit;

    } catch (PDOException $e) {
        header("Location: add_session.php?error=database");
        exit;
    }
}
?>