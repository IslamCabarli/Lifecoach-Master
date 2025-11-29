<?php
// save.php
session_start();
include '../db.php';
if (empty($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$table = $_POST['table'] ?? '';
$idcol = $_POST['idcol'] ?? 'id';
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if (!$table || !$id) {
    die("Yanlış sorğu.");
}

$allowed_tables = [
    'blog','call_to_action','categories','coaching','counter','offer',
    'our_blog','paragraph','sliders','stories','tag','team','testimonial'
];
if (!in_array($table, $allowed_tables)) die("İcazəsiz cədvəl.");

// Şəkil sütunlarını müəyyən et
function isImageColumn($colName) {
    $imageKeywords = ['image', 'img', 'photo', 'picture', 'avatar', 'banner', 'thumbnail'];
    $colLower = strtolower($colName);
    foreach ($imageKeywords as $keyword) {
        if (strpos($colLower, $keyword) !== false) {
            return true;
        }
    }
    return false;
}

// Şəkil yükləmə funksiyası
function uploadImage($file, $uploadDir = '../uploads/') {
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
    if (!in_array($file['type'], $allowedTypes)) {
        return false;
    }
    
    if ($file['size'] > $maxSize) {
        return false;
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $targetPath = $uploadDir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return 'uploads/' . $filename; // verilənlər bazası üçün nisbi yol
    }
    
    return false;
}

// Şəkil sütunlarını emal et
foreach ($_FILES as $col => $file) {
    if (isImageColumn($col) && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        $uploadedPath = uploadImage($file);
        if ($uploadedPath) {
            // Köhnə şəkili sil (əgər varsa)
            $existingKey = 'existing_' . $col;
            if (!empty($_POST[$existingKey])) {
                $oldPath = '../' . $_POST[$existingKey];
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            $_POST[$col] = $uploadedPath;
        }
    } else {
        // Yeni şəkil yüklənməyibsə, köhnə şəkil yolunu saxla
        $existingKey = 'existing_' . $col;
        if (!empty($_POST[$existingKey])) {
            $_POST[$col] = $_POST[$existingKey];
        }
    }
}

// Köməkçi sahələri sil
foreach (array_keys($_POST) as $key) {
    if (strpos($key, 'existing_') === 0) {
        unset($_POST[$key]);
    }
}
unset($_POST['table'], $_POST['idcol'], $_POST['id']);

// SET hissəsini hazırla
$set = [];
$values = [];
foreach ($_POST as $col => $val) {
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $col)) continue;
    $set[] = "`$col` = ?";
    $values[] = $val;
}

if (count($set) === 0) {
    header("Location: edit_table.php?table=" . urlencode($table) . "&id=" . urlencode($id));
    exit;
}

$sql = "UPDATE `$table` SET " . implode(', ', $set) . " WHERE `$idcol` = ? LIMIT 1";
$stmt = $conn->prepare($sql);
if (!$stmt) die("Prepare xətası: " . $conn->error);

$types = str_repeat('s', count($values)) . 'i';
$params = array_merge($values, [$id]);

$bind_names[] = $types;
for ($i=0; $i<count($params); $i++) {
    $bind_names[] = &$params[$i];
}
call_user_func_array([$stmt, 'bind_param'], $bind_names);

$ok = $stmt->execute();
if (!$ok) {
    die("Execute xətası: " . $stmt->error);
}

header("Location: edit_table.php?table=" . urlencode($table) . "&id=" . urlencode($id) . "&success=" . urlencode("Məlumatlar uğurla yeniləndi!"));
exit;