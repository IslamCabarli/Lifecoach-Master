<?php
include 'db.php';
$result = $conn->query("SELECT * FROM coaching");
$section = $result->fetch_assoc();
mysqli_data_seek($result, 0);
?>

<section class="ftco-section bg-light">
  <div class="container">
    <div class="row justify-content-center pb-5 mb-3">
      <div class="col-md-7 heading-section text-center ftco-animate">
        <h2><?php echo $section['section_title']; ?></h2>
        <span class="subheading"><?php echo $section['section_subtitle']; ?></span>
      </div>
    </div>
    <div class="row d-flex no-gutters">
      <div class="col-md-6 d-flex">
        <div class="img img-video d-flex align-self-stretch align-items-center justify-content-center justify-content-md-end mb-4 mb-sm-0" 
             style="background-image:url(<?php echo $section['image']; ?>);">
          <a href="<?php echo $section['video_url']; ?>" class="icon-video popup-vimeo d-flex justify-content-center align-items-center">
            <span class="fa fa-play"></span>
          </a>
        </div>
      </div>
      <div class="col-md-6 pl-md-5 py-md-5">
        <?php while($row = $result->fetch_assoc()): ?>
          <div class="services-2 w-100 d-flex">
            <div class="icon d-flex align-items-center justify-content-center"><span class="<?php echo $row['icon']; ?>"></span></div>
            <div class="text pl-4">
              <h4><?php echo $row['title']; ?></h4>
              <p><?php echo $row['description']; ?></p>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
  </div>
</section>
