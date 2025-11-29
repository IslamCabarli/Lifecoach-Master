<?php
// edit.php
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

// sütun adlarını al
$columns = [];
$res = $conn->query("DESCRIBE `$table`");
if (!$res) {
    die("Cədvəl alınmadı: " . $conn->error);
}
while ($r = $res->fetch_assoc()) $columns[] = $r['Field'];

// Əgər id yoxdursa — bütün sətrləri göstərici siyahı et
if ($id === null) {
    $rows = [];
    $r2 = $conn->query("SELECT * FROM `$table`");
    while ($row = $r2->fetch_assoc()) $rows[] = $row;
?>
    <!DOCTYPE html>
    <html lang="az">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= $table ?> — İdarəetmə Paneli</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="style.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    </head>

    <body>
        <div class="container-fluid">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-md-2 px-0 sidebar">
                    <div class="brand">
                        <i class="bi bi-speedometer2"></i> Admin Panel
                    </div>
                    <nav class="nav flex-column">
                        <a class="nav-link <?= $table === 'blog' ? 'active' : '' ?>" href="edit.php?table=blog">
                            <i class="bi bi-newspaper"></i> Blog
                        </a>
                        <a class="nav-link <?= $table === 'stories' ? 'active' : '' ?>" href="edit.php?table=stories">
                            <i class="bi bi-book"></i> Stories
                        </a>
                        <a class="nav-link <?= $table === 'team' ? 'active' : '' ?>" href="edit.php?table=team">
                            <i class="bi bi-people"></i> Team
                        </a>
                        <a class="nav-link <?= $table === 'our_blog' ? 'active' : '' ?>" href="edit.php?table=our_blog">
                            <i class="bi bi-journal-text"></i> Our Blog
                        </a>
                        <a class="nav-link <?= $table === 'call_to_action' ? 'active' : '' ?>" href="edit.php?table=call_to_action">
                            <i class="bi bi-megaphone"></i> Call to Action
                        </a>
                        <a class="nav-link <?= $table === 'categories' ? 'active' : '' ?>" href="edit.php?table=categories">
                            <i class="bi bi-tags"></i> Categories
                        </a>
                        <a class="nav-link <?= $table === 'coaching' ? 'active' : '' ?>" href="edit.php?table=coaching">
                            <i class="bi bi-award"></i> Coaching
                        </a>
                        <a class="nav-link <?= $table === 'counter' ? 'active' : '' ?>" href="edit.php?table=counter">
                            <i class="bi bi-bar-chart"></i> Counter
                        </a>
                        <a class="nav-link <?= $table === 'offer' ? 'active' : '' ?>" href="edit.php?table=offer">
                            <i class="bi bi-gift"></i> Offer
                        </a>
                        <a class="nav-link <?= $table === 'paragraph' ? 'active' : '' ?>" href="edit.php?table=paragraph">
                            <i class="bi bi-paragraph"></i> Paragraph
                        </a>
                        <a class="nav-link <?= $table === 'sliders' ? 'active' : '' ?>" href="edit.php?table=sliders">
                            <i class="bi bi-images"></i> Sliders
                        </a>
                        <a class="nav-link <?= $table === 'tag' ? 'active' : '' ?>" href="edit.php?table=tag">
                            <i class="bi bi-tag"></i> Tags
                        </a>
                        <a class="nav-link <?= $table === 'testimonial' ? 'active' : '' ?>" href="edit.php?table=testimonial">
                            <i class="bi bi-chat-quote"></i> Testimonial
                        </a>
                        <hr style="border-color: rgba(255,255,255,0.2); margin: 20px 10px;">
                        <a class="nav-link" href="logout.php">
                            <i class="bi bi-box-arrow-right"></i> Çıxış
                        </a>
                    </nav>
                </div>

                <!-- Main Content -->
                <div class="col-md-10 main-content">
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
                    <div class="header-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2><i class="bi bi-table"></i> <?= htmlspecialchars(ucfirst($table)) ?></h2>
                                <p class="text-muted mb-0 mt-2">Bütün məlumatları idarə edin</p>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <span class="badge bg-primary" style="font-size: 14px; padding: 10px 15px;">
                                    Toplam: <?= count($rows) ?> sətir
                                </span>
                                <a href="create.php?table=<?= urlencode($table) ?>" class="btn-create-new">
                                    <i class="bi bi-plus-circle-fill"></i> Yeni Əlavə Et
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="data-table">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <?php foreach ($columns as $c): ?>
                                            <th><?= htmlspecialchars($c) ?></th>
                                        <?php endforeach; ?>
                                        <th style="width: 180px;">Əməliyyat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($rows as $r): ?>
                                        <tr>
                                            <?php foreach ($columns as $c): ?>
                                                <td class="<?= (strlen($r[$c] ?? '') > 50) ? 'text-truncate-custom' : '' ?>">
                                                    <?php if ($c === 'id' || $c === $columns[0]): ?>
                                                        <span class="badge-id">#<?= htmlspecialchars($r[$c] ?? '') ?></span>
                                                    <?php else: ?>
                                                        <?= htmlspecialchars(mb_substr($r[$c] ?? '', 0, 200), ENT_QUOTES, 'UTF-8') ?>
                                                    <?php endif; ?>
                                                </td>
                                            <?php endforeach; ?>
                                            <td>
                                                <?php
                                                $idcol = in_array('id', $columns) ? 'id' : $columns[0];
                                                ?>
                                                <div class="action-buttons">
                                                    <a href="edit_table.php?table=<?= urlencode($table) ?>&id=<?= urlencode($r[$idcol]) ?>" class="btn-edit">
                                                        <i class="bi bi-pencil-square"></i> Edit
                                                    </a>
                                                    <a href="delete.php?table=<?= urlencode($table) ?>&id=<?= urlencode($r[$idcol]) ?>"
                                                        class="btn-delete"
                                                        onclick="return confirm('Bu sətri silmək istədiyinizdən əminsiniz?')">
                                                        <i class="bi bi-trash"></i> Sil
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>

    </html>
<?php
    exit;
}

// Əgər id varsa — yalnız həmin sətri çək və form göstər
$idcol = in_array('id', $columns) ? 'id' : $columns[0];

$stmt = $conn->prepare("SELECT * FROM `$table` WHERE `$idcol` = ? LIMIT 1");
if (!$stmt) die("Prepare xətası: " . $conn->error);
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
if (!$row) die("Sətrinizi tapa bilmədim.");

?>