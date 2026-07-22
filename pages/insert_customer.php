<?php
require '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $contact = trim($_POST['contact']);
    $medical = trim($_POST['medical']);
    // Validate required fields before saving the record
    if (empty($name) || empty($contact)) {
        header("Location: add_customer.php?error=missing");
        exit;
    }
    // Validate customer name format
    if (!preg_match("/^[a-zA-Z\s'-]{2,100}$/", $name)) {
        header("Location: add_customer.php?error=name");
        exit;
    }
    // Validate UK mobile and landline contact numbers
    if (!preg_match("/^(\+44\d{10}|07\d{9}|01\d{8,9}|02\d{8,9})$/", $contact)) {
        header("Location: add_customer.php?error=contact");
        exit;
    }

    try {

        $sql = "
            INSERT INTO customer (name, contact, medical)
            VALUES (:name, :contact, :medical)
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':name' => $name,
            ':contact' => $contact,
            ':medical' => $medical !== '' ? $medical : null
        ]);

        header("Location: manage_customers.php");
        exit;

    } catch (PDOException $e) {

        header("Location: add_customer.php?error=database");
        exit;

    }
}
?>