<?php
session_start();
if (!isset($_SESSION['user_id'], $_SESSION['user_email'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: add_author.php");
    exit;
}

require_once __DIR__ . "/db_connection.php";

$authorName = trim($_POST['author_name'] ?? '');

if ($authorName === '') {
    header("Location: add_author.php?error=Author name is required.");
    exit;
}

try {
    $stmt = $conn->prepare("SELECT id FROM author WHERE LOWER(name) = LOWER(?) LIMIT 1");
    $stmt->execute([$authorName]);
    if ($stmt->fetch()) {
        header("Location: add_author.php?error=Author already exists.");
        exit;
    }

    $insert = $conn->prepare("INSERT INTO author (name) VALUES (?)");
    $insert->execute([$authorName]);
    header("Location: add_author.php?success=Author added successfully.");
    exit;
} catch (PDOException $e) {
    header("Location: add_author.php?error=Unable to save author right now.");
    exit;
}
