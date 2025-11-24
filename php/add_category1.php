<?php
session_start();
if (!isset($_SESSION['user_id'], $_SESSION['user_email'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: add_category.php");
    exit;
}

require_once __DIR__ . "/db_connection.php";

$categoryName = trim($_POST['category_name'] ?? '');

if ($categoryName === '') {
    header("Location: add_category.php?error=Category name is required.");
    exit;
}

try {
    $stmt = $conn->prepare("SELECT id FROM categories WHERE LOWER(category) = LOWER(?) LIMIT 1");
    $stmt->execute([$categoryName]);
    if ($stmt->fetch()) {
        header("Location: add_category.php?error=Category already exists.");
        exit;
    }

    $insert = $conn->prepare("INSERT INTO categories (category) VALUES (?)");
    $insert->execute([$categoryName]);
    header("Location: add_category.php?success=Category created successfully.");
    exit;
} catch (PDOException $e) {
    header("Location: add_category.php?error=Unable to save category right now.");
    exit;
}

