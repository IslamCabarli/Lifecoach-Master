<?php
include 'db.php';
$sql = "SELECT * FROM stories";
$result = mysqli_query($conn, $sql);
$query = $conn->query("SELECT * FROM our_blog ORDER BY id");
$cavab = $conn->query("SELECT * FROM categories");
$tag = $conn->query("SELECT * FROM tag");
$text = $conn->query("SELECT * FROM paragraph");

?>

<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_2.jpg');" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text align-items-end">
      <div class="col-md-9 ftco-animate pb-5">
        <p class="breadcrumbs mb-2"><span class="mr-2"><a href="index.html">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Stories <i class="ion-ios-arrow-forward"></i></span></p>
        <h1 class="mb-0 bread">Successful Stories</h1>
      </div>
    </div>
  </div>
</section>

<section class="ftco-section">
  <div class="container">
    <div class="row">
      <div class="col-lg-8 ftco-animate">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <div class="story-wrap d-md-flex align-items-center">
            <div class="img" style="background-image: url(<?php echo $row['image']; ?>);"></div>
            <div class="text pl-md-5">
              <h4>Story About: <span><?php echo $row['title']; ?></span></h4>
              <p><?php echo $row['description']; ?></p>
              <p><a href="#" class="btn btn-primary">Read more</a></p>
            </div>
          </div>
        <?php endwhile; ?>
        <div class="row mt-5">
          <div class="col">
            <div class="block-27">
              <ul>
                <li><a href="#">&lt;</a></li>
                <li class="active"><span>1</span></li>
                <li><a href="#">2</a></li>
                <li><a href="#">3</a></li>
                <li><a href="#">4</a></li>
                <li><a href="#">5</a></li>
                <li><a href="#">&gt;</a></li>
              </ul>
            </div>
          </div>
        </div>

      </div> <!-- .col-md-8 -->
      <div class="col-lg-4 sidebar pl-lg-5 ftco-animate">
        <div class="sidebar-box">
          <form action="#" class="search-form">
            <div class="form-group">
              <span class="fa fa-search"></span>
              <input type="text" class="form-control" placeholder="Type a keyword and hit enter">
            </div>
          </form>
        </div>
        <div class="sidebar-box ftco-animate">
          <div class="categories">
            <h3>Categories</h3>
            <?php while ($row = $cavab->fetch_assoc()): ?>
              <li><a href="#"><?php echo $row['name']; ?> <span class="ion-ios-arrow-forward"></span></a></li>
            <?php endwhile; ?>
          </div>
        </div>

        <div class="sidebar-box ftco-animate">
          <h3>Recent Blog</h3>
          <?php while ($row = $query->fetch_assoc()) {?>
          <div class="block-21 mb-4 d-flex">
            <a class="blog-img mr-4" style="background-image: url('<?php echo $row['image']; ?>');"></a>
            <div class="text">
              <h3 class="heading"><a href="#"><?php echo $row['title']; ?></a></h3>
              <div class="meta">
                <div><a href="#"><span class="icon-calendar"></span> <?php echo $row['date']; ?></a></div>
                <div><a href="#"><span class="icon-person"></span> <?php echo $row['author']; ?></a></div>
                <div><a href="#"><span class="icon-chat"></span> <?php echo $row['comments']; ?></a></div>
              </div>
            </div>
          </div>
          <?php
          }
          ?>
        </div>

        <div class="sidebar-box ftco-animate">
          <h3>Tag Cloud</h3>

          <div class="tagcloud">
            <?php while ($row = $tag->fetch_assoc()): ?>
              <a href="#" class="tag-cloud-link"><?php echo $row['name']; ?></a>
            <?php endwhile; ?>
        </div>
        </div>

        <div class="sidebar-box ftco-animate">
          <h3>Paragraph</h3>
          <?php while ($row = $text->fetch_assoc()): ?>
          <p>
            <?php echo $row['text']; ?>
          </p>
        </div>
        <?php endwhile; ?>
      </div>

    </div>
  </div>
</section>