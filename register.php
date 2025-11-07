<?php
// register.php
require 'config.php';

function uploadPhoto($file) {
    if ($file['error'] !== UPLOAD_ERR_OK) return null;
    $allowed = ['image/jpeg','image/png','image/gif'];
    if (!in_array($file['type'], $allowed)) return null;
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $targetDir = __DIR__ . '/uploads';
    if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
    $filename = uniqid('photo_', true) . '.' . $ext;
    $dest = $targetDir . '/' . $filename;
    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return 'uploads/' . $filename; // web path
    }
    return null;
}

// sanitize + simple validation
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$course = trim($_POST['course'] ?? '');
$dob = $_POST['dob'] ?? null;

if (!$name || !$email) {
    die('Name and email are required.');
}

$photoPath = null;
if (!empty($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
    $photoPath = uploadPhoto($_FILES['photo']);
}

try {
    $stmt = $pdo->prepare("INSERT INTO students (name, email, phone, course, dob, photo) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $email, $phone, $course, $dob ?: null, $photoPath]);
    $id = $pdo->lastInsertId();
    // redirect to admit card
    header("Location: admit_card.php?id=" . $id);
    exit;
} catch (PDOException $e) {
    if ($e->getCode() == 23000) { // duplicate email
        die('Email already registered.');
    }
    die('DB error: ' . $e->getMessage());
}
