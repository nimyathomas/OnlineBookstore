<?php
session_start();
if (!isset($_SESSION['user_id'], $_SESSION['user_email'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: add_book.php");
    exit;
}

require_once __DIR__ . "/db_connection.php";

$title       = trim($_POST['title'] ?? '');
$authorId    = (int) ($_POST['author_id'] ?? 0);
$categoryId  = (int) ($_POST['category_id'] ?? 0);
$description = trim($_POST['description'] ?? '');

if ($title === '' || $authorId <= 0 || $categoryId <= 0 || $description === '') {
    header("Location: add_book.php?error=All fields are required.");
    exit;
}

$coverFile = $_FILES['cover'] ?? null;
$bookFile  = $_FILES['book_file'] ?? null;

if (!$coverFile || $coverFile['error'] !== UPLOAD_ERR_OK) {
    header("Location: add_book.php?error=Please upload a valid cover image.");
    exit;
}

if (!$bookFile || $bookFile['error'] !== UPLOAD_ERR_OK) {
    header("Location: add_book.php?error=Please upload a valid PDF file.");
    exit;
}

$allowedCoverExt = ['png', 'jpg', 'jpeg', 'webp'];
$allowedPdfExt   = ['pdf'];

$coverExt = strtolower(pathinfo($coverFile['name'], PATHINFO_EXTENSION));
$bookExt  = strtolower(pathinfo($bookFile['name'], PATHINFO_EXTENSION));

if (!in_array($coverExt, $allowedCoverExt, true)) {
    header("Location: add_book.php?error=Cover must be PNG, JPG, or WEBP.");
    exit;
}

if (!in_array($bookExt, $allowedPdfExt, true)) {
    header("Location: add_book.php?error=Book file must be PDF.");
    exit;
}

if ($coverFile['size'] > 2 * 1024 * 1024) {
    header("Location: add_book.php?error=Cover image exceeds 2 MB.");
    exit;
}

if ($bookFile['size'] > 15 * 1024 * 1024) {
    header("Location: add_book.php?error=PDF exceeds 15 MB.");
    exit;
}

$authorCheck = $conn->prepare("SELECT id FROM author WHERE id = ? LIMIT 1");
$authorCheck->execute([$authorId]);
if (!$authorCheck->fetchColumn()) {
    header("Location: add_book.php?error=Selected author does not exist.");
    exit;
}

$categoryCheck = $conn->prepare("SELECT id FROM categories WHERE id = ? LIMIT 1");
$categoryCheck->execute([$categoryId]);
if (!$categoryCheck->fetchColumn()) {
    header("Location: add_book.php?error=Selected category does not exist.");
    exit;
}

$coverDir = realpath(__DIR__ . '/../uploads/cover');
$fileDir  = realpath(__DIR__ . '/../uploads/files');

if (!$coverDir || !$fileDir) {
    header("Location: add_book.php?error=Upload directories are missing.");
    exit;
}

$coverName = uniqid("cover_", true) . "." . $coverExt;
$fileName  = uniqid("book_", true) . "." . $bookExt;

$coverPath = $coverDir . DIRECTORY_SEPARATOR . $coverName;
$filePath  = $fileDir . DIRECTORY_SEPARATOR . $fileName;

if (!move_uploaded_file($coverFile['tmp_name'], $coverPath)) {
    header("Location: add_book.php?error=Unable to save cover image.");
    exit;
}

if (!move_uploaded_file($bookFile['tmp_name'], $filePath)) {
    @unlink($coverPath);
    header("Location: add_book.php?error=Unable to save PDF file.");
    exit;
}

try {
    $stmt = $conn->prepare("INSERT INTO books (title, author_id, description, category_id, cover, file) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$title, $authorId, $description, $categoryId, $coverName, $fileName]);
    header("Location: add_book.php?success=Book published successfully.");
    exit;
} catch (PDOException $e) {
    @unlink($coverPath);
    @unlink($filePath);
    header("Location: add_book.php?error=Unable to save book right now.");
    exit;
}

