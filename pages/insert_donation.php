<?php
require '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $supporter_id = $_POST['supporter_id'];
    $date = $_POST['date'];
    $amount = $_POST['amount'];

    // Validate required fields before saving the record
    if (empty($supporter_id) || empty($date) || empty($amount)) {
        header("Location: add_donation.php?error=missing");
        exit;
    }
    if ($amount <= 0) {
        header("Location: add_donation.php?error=amount");
        exit;
    }
    // Prevent future dates because donations should only record completed payments
    $current_date = date("Y-m-d");

    if ($date > $current_date) {
        header("Location: add_donation.php?error=date");
        exit;
    }

    try {
        $sql = "
            INSERT INTO donation
            (supporter_id, date, amount)
            VALUES
            (:supporter_id, :date, :amount)
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':supporter_id' => $supporter_id,
            ':date' => $date,
            ':amount' => $amount
        ]);

        header("Location: manage_donations.php");
        exit;

    } catch (PDOException $e) {
        header("Location: add_donation.php?error=database");
        exit;
    }
}
?>