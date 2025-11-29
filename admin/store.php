<?php
// store.php - Yeni məlumat əlavə etmək üçün
session_start();
include '../db.php';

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

$table = $_POST['table'] ?? '';
if (!in_array($table, $allowed_tables)) {
    die("İcazəsiz cədvəl.");
}

// Şəkil yükləmə funksiyası
function uploadImage($file) {
    $uploadDir = '../uploads/';
    
    // Qovluq yoxdursa yarat
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Fayl yoxlaması
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Fayl yüklənərkən xəta baş verdi'];
    }
    
    // Fayl növünü yoxla
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, $allowedTypes)) {
        return ['success' => false, 'error' => 'Yalnız JPG, PNG, GIF və WEBP formatları qəbul edilir'];
    }
    
    // Fayl ölçüsünü yoxla (5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        return ['success' => false, 'error' => 'Fayl ölçüsü 5MB-dan böyük ola bilməz'];
    }
    
    // Unikal fayl adı yarat
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $filepath = $uploadDir . $filename;
    
    // Faylı köçür
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'path' => 'uploads/' . $filename];
    }
    
    return ['success' => false, 'error' => 'Fayl yüklənərkən xəta baş verdi'];
}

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

// Sütunları al
$columns = [];
$res = $conn->query("DESCRIBE `$table`");
while ($r = $res->fetch_assoc()) {
    $columns[] = $r['Field'];
}

// id sütununu tap və çıxar
$idcol = in_array('id', $columns) ? 'id' : $columns[0];
$columns = array_filter($columns, function($col) use ($idcol) {
    return $col !== $idcol;
});

// INSERT sorğusu hazırla
$columnNames = [];
$placeholders = [];
$params = [];
$types = '';

foreach ($columns as $col) {
    $columnNames[] = "`$col`";
    $placeholders[] = '?';
    
    // Şəkil sütunumu?
    if (isImageColumn($col)) {
        // Şəkil yüklənibmi?
        if (isset($_FILES[$col]) && $_FILES[$col]['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploadResult = uploadImage($_FILES[$col]);
            
            if ($uploadResult['success']) {
                $params[] = $uploadResult['path'];
                $types .= 's';
            } else {
                header("Location: create.php?table=" . urlencode($table) . "&error=" . urlencode($uploadResult['error']));
                exit;
            }
        } else {
            // Şəkil yüklənməyibsə boş
            $params[] = '';
            $types .= 's';
        }
    } else {
        // Normal sahələr
        $params[] = $_POST[$col] ?? '';
        $types .= 's';
    }
}

if (empty($columnNames)) {
    header("Location: create.php?table=" . urlencode($table) . "&error=Heç bir sahə tapılmadı");
    exit;
}

$sql = "INSERT INTO `$table` (" . implode(', ', $columnNames) . ") VALUES (" . implode(', ', $placeholders) . ")";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    header("Location: create.php?table=" . urlencode($table) . "&error=Sorğu xətası: " . urlencode($conn->error));
    exit;
}

$stmt->bind_param($types, ...$params);

if ($stmt->execute()) {
    header("Location: edit.php?table=" . urlencode($table) . "&success=Yeni məlumat uğurla əlavə edildi!");
} else {
    header("Location: create.php?table=" . urlencode($table) . "&error=Əlavə edilərkən xəta baş verdi: " . urlencode($stmt->error));
}

$stmt->close();
$conn->close();
exit;