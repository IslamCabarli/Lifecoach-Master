<?php
include 'db.php';
$result = $conn->query("SELECT * FROM offer");
$section = $result->fetch_assoc(); 
mysqli_data_seek($result, 0); 
?>

<section class="ftco-section">
  <div class="container">
    <div class="row justify-content-center pb-5 mb-3">
      <div class="col-md-7 heading-section text-center ftco-animate">
        <h2><?php echo $section['section_title']; ?></h2>
        <span class="subheading"><?php echo $section['section_subtitle']; ?></span>
      </div>
    </div>
    <div class="row">
      <?php while($row = $result->fetch_assoc()): ?>
        <div class="col-md-3 d-flex services align-self-stretch px-4 ftco-animate">
          <div class="d-block text-center">
            <div class="icon d-flex justify-content-center align-items-center">
              <span class="<?php echo $row['icon']; ?>"></span>
            </div>
            <div class="media-body p-2 mt-3">
              <h3 class="heading"><?php echo $row['title']; ?></h3>
              <p><?php echo $row['description']; ?></p>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>
