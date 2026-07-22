<?php
require '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $contact = trim($_POST['contact']);
    $location = trim($_POST['location']);

    // Validate required fields before saving the record
    if (empty($name) || empty($contact) || empty($location)) {
        header("Location: add_school.php?error=missing");
        exit;
    }
    // Validate UK mobile and landline contact numbers
    if (!preg_match("/^(\+44\d{10}|07\d{9}|01\d{8,9}|02\d{8,9})$/", $contact)) {
        header("Location: add_school.php?error=contact");
        exit;
    }

    try {
        $sql = "
            INSERT INTO school (name, contact, location)
            VALUES (:name, :contact, :location)
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':name' => $name,
            ':contact' => $contact,
            ':location' => $location
        ]);

        header("Location: manage_schools.php");
        exit;

    } catch (PDOException $e) {
        header("Location: add_school.php?error=database");
        exit;
    }
}
?>