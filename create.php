<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = $_POST['price'] ?? 0;
    $quantity = $_POST['quantity'] ?? 0;

    if ($name === '') {
        die('Name required');
    }

    $stmt = $mysqli->prepare("INSERT INTO products (name, price, quantity) VALUES (?, ?, ?)");
    if (!$stmt) {
        die('Prepare failed: ' . $mysqli->error);
    }
    // types: s = string, d = double, i = integer
    $stmt->bind_param("sdi", $name, $price, $quantity);
    if ($stmt->execute()) {
        $stmt->close();
        header('Location: index.php');
        exit;
    } else {
        die('Insert failed: ' . $stmt->error);
    }
} else {
    header('Location: index.php');
    exit;
}
