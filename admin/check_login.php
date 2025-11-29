<?php
// check_login.php
session_start();
include '../db.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    header("Location: login.php?error=Boş+meydanlar");
    exit;
}
$stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ? LIMIT 1");
if (!$stmt) {
    die("Prepare xətası: " . $conn->error);
}
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
    $stored = $user['password'];

    $ok = false;
    if (password_verify($password, $stored)) {
        $ok = true;
    } else {
        // Plain-text parol yoxlaması (köhnə sistemlər üçün)
        if (hash_equals((string)$stored, (string)$password)) {
            $ok = true;
        }
    }

    if ($ok) {
        // Uğurlu giriş - BURADA admin session set et
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['admin'] = true; // ← BU ƏLAVƏ EDİLDİ
        
        header("Location: edit.php");
        exit;
    } else {
        header("Location: login.php?error=İstifadəçi+adı+və+ya+parol+yanlışdır");
        exit;
    }
} else {
    header("Location: login.php?error=İstifadəçi+tapılmadı");
    exit;
}