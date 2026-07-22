<?php
require '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_id = $_POST['customer_id'];
    $session_id = $_POST['session_id'];

    if (empty($customer_id) || empty($session_id)) {
        header("Location: register_customer.php?error=missing");
        exit;
    }

    try {
        // Prevent duplicate customer registrations for the same session
        $checkDuplicate = $pdo->prepare("
            SELECT COUNT(*)
            FROM customersession
            WHERE customer_id = :customer_id
            AND session_id = :session_id
        ");

        $checkDuplicate->execute([
            ':customer_id' => $customer_id,
            ':session_id' => $session_id
        ]);

        if ($checkDuplicate->fetchColumn() > 0) {
            header("Location: register_customer.php?error=duplicate");
            exit;
        }
        // Check whether the session has reached maximum customer capacity
        $checkCapacity = $pdo->prepare("
            SELECT
                s.cust_capacity,
                COUNT(cs.customer_id) AS registered_customers
            FROM session s
            LEFT JOIN customersession cs ON s.session_id = cs.session_id
            WHERE s.session_id = :session_id
            GROUP BY s.session_id, s.cust_capacity
        ");

        $checkCapacity->execute([
            ':session_id' => $session_id
        ]);

        $capacity = $checkCapacity->fetch(PDO::FETCH_ASSOC);

        if (!$capacity) {
            header("Location: register_customer.php?error=missing");
            exit;
        }

        if ($capacity['registered_customers'] >= $capacity['cust_capacity']) {
            header("Location: register_customer.php?error=capacity");
            exit;
        }
        // Register the customer to the selected session
        $sql = "
            INSERT INTO customersession
            (customer_id, session_id, attended)
            VALUES
            (:customer_id, :session_id, 0)
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':customer_id' => $customer_id,
            ':session_id' => $session_id
        ]);

        header("Location: session_register.php?session_id=" . urlencode($session_id));
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        echo "Unable to register the customer. Please try again.";
    }
}
?>
