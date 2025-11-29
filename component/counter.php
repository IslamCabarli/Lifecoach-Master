<?php
include 'db.php';
$query = $conn->query("SELECT * FROM counter");
?>
<section class="ftco-counter" id="section-counter">
    <div class="container">
        <div class="row">
            <?php while ($row = $query->fetch_assoc()): ?>
                <div class="col-md-6 col-lg-3 d-flex justify-content-center counter-wrap ftco-animate">
                    <div class="block-18 text-center">
                        <div class="text">
                            <strong class="number" data-number="<?= $row['number']; ?>">0</strong>
                        </div>
                        <div class="text">
                            <span><?= $row['text']; ?></span>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>
