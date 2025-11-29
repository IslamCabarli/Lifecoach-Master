<?php
// delete.php
session_start();
include '../db.php';

// Admin yoxlaması
if (empty($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// İcazəli cədvəllər
$allowed_tables = [
    'blog',
    'call_to_action',
    'categories',
    'coaching',
    'counter',
    'offer',
    'our_blog',
    'paragraph',
    'sliders',
    'stories',
    'tag',
    'team',
    'testimonial'
];

// Parametrləri al
$table = $_GET['table'] ?? '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Təhlükəsizlik yoxlamaları
if (!in_array($table, $allowed_tables)) {
    die("İcazəsiz cədvəl seçimi.");
}

if ($id <= 0) {
    die("Yanlış ID.");
}

// ID sütununu tap
$columns = [];
$res = $conn->query("DESCRIBE `$table`");
if (!$res) {
    die("Cədvəl alınmadı: " . $conn->error);
}
while ($r = $res->fetch_assoc()) {
    $columns[] = $r['Field'];
}

$idcol = in_array('id', $columns) ? 'id' : $columns[0];

// Sətri sil
$stmt = $conn->prepare("DELETE FROM `$table` WHERE `$idcol` = ? LIMIT 1");
if (!$stmt) {
    die("Prepare xətası: " . $conn->error);
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // Uğurlu silmə
    header("Location: edit.php?table=" . urlencode($table) . "&success=Sətir uğurla silindi");
    exit;
} else {
    // Xəta baş verdi
    header("Location: edit.php?table=" . urlencode($table) . "&error=Silinmə zamanı xəta baş verdi");
    exit;
}