<?php
// edit_table.php
session_start();
include '../db.php';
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

// id (sətiri redaktə etmək üçün)
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

if ($id === null) {
    header("Location: edit.php?table=" . urlencode($table));
    exit;
}

// sütun adlarını al
$columns = [];
$res = $conn->query("DESCRIBE `$table`");
if (!$res) {
    die("Cədvəl alınmadı: " . $conn->error);
}
while ($r = $res->fetch_assoc()) $columns[] = $r['Field'];

// id sütununu təyin et
$idcol = in_array('id', $columns) ? 'id' : $columns[0];

// Sətiri çək
$stmt = $conn->prepare("SELECT * FROM `$table` WHERE `$idcol` = ? LIMIT 1");
if (!$stmt) die("Prepare xətası: " . $conn->error);
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
if (!$row) die("Sətrinizi tapa bilmədim.");

// Şəkil sütunlarını müəyyən et (image, img, photo, picture və s.)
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
    <title><?= $table ?> — Edit #<?= htmlspecialchars($row[$idcol]) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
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
    </style>
</head>
<body>
    <div class="edit-container">
        <div class="edit-header">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="edit.php?table=<?= urlencode($table) ?>" class="back-link">
                    <i class="bi bi-arrow-left"></i> Bütün sətrlərə qayıt
                </a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Çıxış
                </a>
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <h2><i class="bi bi-pencil-square"></i> <?= htmlspecialchars(ucfirst($table)) ?> - Redaktə</h2>
                <span class="badge-editing">#<?= htmlspecialchars($row[$idcol]) ?></span>
            </div>
        </div>

        <div class="edit-form">
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> <?= htmlspecialchars($_GET['success']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($_GET['error']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form action="save.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="table" value="<?= htmlspecialchars($table) ?>">
                <input type="hidden" name="idcol" value="<?= htmlspecialchars($idcol) ?>">
                <input type="hidden" name="id" value="<?= htmlspecialchars($row[$idcol]) ?>">

                <?php foreach ($columns as $col):
                    if ($col === $idcol) continue;
                    $value = $row[$col] ?? '';
                    $is_image = isImageColumn($col);
                    // Slider cədvəli üçün TinyMCE söndür
                    $use_tinymce = $table !== 'sliders' && !$is_image && (is_null($value) || mb_strlen($value) > 120 || stripos($col, 'content') !== false || stripos($col, 'desc') !== false || stripos($col, 'text') !== false);
                    $is_textarea = !$is_image && !$use_tinymce && (is_null($value) || mb_strlen($value) > 50 || stripos($col, 'desc') !== false || stripos($col, 'text') !== false);
                ?>
                    <div class="form-field">
                        <label>
                            <i class="bi bi-<?= $is_image ? 'image' : ($is_textarea ? 'file-text' : 'input-cursor-text') ?>"></i>
                            <?= htmlspecialchars($col) ?>
                        </label>
                        
                        <?php if ($is_image): ?>
                            <div class="image-upload-container">
                                <?php if (!empty($value)): ?>
                                    <div class="current-image">
                                        <p class="text-muted mb-2">Mövcud şəkil:</p>
                                        <img src="../<?= htmlspecialchars($value) ?>" alt="Current" class="image-preview" id="current_<?= htmlspecialchars($col) ?>">
                                        <input type="hidden" name="existing_<?= htmlspecialchars($col) ?>" value="<?= htmlspecialchars($value) ?>">
                                    </div>
                                <?php endif; ?>
                                <div class="file-input-wrapper mt-3">
                                    <label class="file-input-label">
                                        <i class="bi bi-upload"></i> Yeni şəkil seç
                                    </label>
                                    <input type="file" 
                                           name="<?= htmlspecialchars($col) ?>" 
                                           accept="image/*"
                                           onchange="previewImage(this, 'preview_<?= htmlspecialchars($col) ?>')">
                                </div>
                                <img id="preview_<?= htmlspecialchars($col) ?>" class="image-preview" style="display:none;">
                                <p class="text-muted mt-2 mb-0"><small>JPG, PNG, GIF - Max 5MB</small></p>
                            </div>
                        <?php elseif ($is_textarea): ?>
                            <textarea class="tinymce form-control" name="<?= htmlspecialchars($col) ?>"><?= htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                        <?php else: ?>
                            <input type="text" class="form-control" name="<?= htmlspecialchars($col) ?>" value="<?= htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        <i class="bi bi-check-circle"></i> Yadda saxla
                    </button>
                    <a href="edit.php?table=<?= urlencode($table) ?>" class="btn-cancel">
                        <i class="bi bi-x-circle"></i> Ləğv et
                    </a>
                </div>
            </form>

            <div class="delete-section">
                <h5 class="text-danger mb-3"><i class="bi bi-exclamation-triangle"></i> Təhlükəli Əməliyyat</h5>
                <p class="text-muted mb-3">Bu sətri silmək istəyirsinizsə, aşağıdakı düyməyə klikləyin. Bu əməliyyat geri qaytarıla bilməz.</p>
                <a href="delete.php?table=<?= urlencode($table) ?>&id=<?= urlencode($row[$idcol]) ?>" 
                   class="btn-delete-record"
                   onclick="return confirm('Bu sətri silmək istədiyinizdən əminsiniz? Bu əməliyyat geri qaytarıla bilməz!')">
                    <i class="bi bi-trash"></i> Bu sətri sil
                </a>
            </div>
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