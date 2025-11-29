<?php
// create.php
session_start();
include '../db.php';

// Admin yoxlaması
if (empty($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// İcazəli cədvəllərin siyahısı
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

// table parametri
$table = $_GET['table'] ?? 'blog';
if (!in_array($table, $allowed_tables)) {
    die("İcazəsiz cədvəl seçimi.");
}

// sütun adlarını al
$columns = [];
$res = $conn->query("DESCRIBE `$table`");
if (!$res) {
    die("Cədvəl alınmadı: " . $conn->error);
}
while ($r = $res->fetch_assoc()) {
    $columns[] = $r['Field'];
}

// id sütununu tap
$idcol = in_array('id', $columns) ? 'id' : $columns[0];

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
?>
<!DOCTYPE html>
<html lang="az">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $table ?> — Yeni Əlavə Et</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
     <script src="https://cdn.tiny.cloud/1/drwovk52wnl31ib3yqipahuyl1yjjbjtpx5s2ntisvs55w6c/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: 'textarea.tinymce',
            height: 400,
            plugins: 'lists link image table code',
            toolbar: 'undo redo | bold italic underline | alignleft aligncenter alignright | bullist numlist | code',
            menubar: false
        });
    </script>

    <link rel="stylesheet" href="style.css"></head>

<body>
    <div class="create-container">
        <div class="create-header">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="edit.php?table=<?= urlencode($table) ?>" class="back-link">
                    <i class="bi bi-arrow-left"></i> Bütün sətrlərə qayıt
                </a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Çıxış
                </a>
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <h2><i class="bi bi-plus-circle"></i> <?= htmlspecialchars(ucfirst($table)) ?> - Yeni Əlavə Et</h2>
                <span class="badge-new">YENİ</span>
            </div>
        </div>

        <div class="create-form">
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($_GET['error']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="info-box">
                <p><i class="bi bi-info-circle"></i> Bütün lazımi sahələri dolduraraq yeni məlumat əlavə edə bilərsiniz.</p>
            </div>

            <form action="store.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="table" value="<?= htmlspecialchars($table) ?>">

                <?php foreach ($columns as $col):
                    // id sütununu göstərmə (auto-increment)
                    if ($col === $idcol) continue;

                    $is_image = isImageColumn($col);
                    // Slider cədvəli üçün TinyMCE söndür
                    $use_tinymce = $table !== 'sliders' && !$is_image && (stripos($col, 'content') !== false || 
                                   stripos($col, 'desc') !== false || 
                                   stripos($col, 'text') !== false ||
                                   stripos($col, 'body') !== false);
                    $is_textarea = !$is_image && (mb_strlen($col) > 50 || stripos($col, 'desc') !== false || stripos($col, 'text') !== false);
                ?>
                    <div class="form-field">
                        <label>
                            <i class="bi bi-<?= $is_image ? 'image' : ($is_textarea ? 'file-text' : 'input-cursor-text') ?>"></i>
                            <?= htmlspecialchars($col) ?>
                        </label>

                        <?php if ($is_image): ?>
                            <div class="image-upload-container">
                                <div class="file-input-wrapper">
                                    <label class="file-input-label">
                                        <i class="bi bi-upload"></i> Şəkil seç
                                    </label>
                                    <input type="file" 
                                           name="<?= htmlspecialchars($col) ?>" 
                                           accept="image/*"
                                           onchange="previewImage(this, 'preview_<?= htmlspecialchars($col) ?>')">
                                </div>
                                <img id="preview_<?= htmlspecialchars($col) ?>" class="image-preview">
                                <p class="text-muted mt-2 mb-0"><small>JPG, PNG, GIF - Max 5MB</small></p>
                            </div>
                        <?php elseif ($is_textarea): ?>
                            <textarea class="tinymce form-control" name="<?= htmlspecialchars($col) ?>"></textarea>
                        <?php else: ?>
                            <input type="text" class="form-control" name="<?= htmlspecialchars($col) ?>" value="">
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

                <div class="form-actions">
                    <button type="submit" class="btn-create">
                        <i class="bi bi-check-circle"></i> Əlavə Et
                    </button>
                    <a href="edit.php?table=<?= urlencode($table) ?>" class="btn-cancel">
                        <i class="bi bi-x-circle"></i> Ləğv et
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function previewImage(input, previewId) {
            const preview = document.getElementById(previewId);
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>

</html>