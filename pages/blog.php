   <?php
   include 'db.php';
    $query = $conn->query("SELECT * FROM blog ORDER BY id");
   ?>
   <section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_2.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-end">
          <div class="col-md-9 ftco-animate pb-5">
          	<p class="breadcrumbs mb-2"><span class="mr-2"><a href="home.html">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Blog <i class="ion-ios-arrow-forward"></i></span></p>
            <h1 class="mb-0 bread">Blog</h1>
          </div>
        </div>
      </div>
    </section>
		
		<section class="ftco-section">
      <div class="container">
        <div class="row d-flex">
          <?php while ($row = $query->fetch_assoc()): ?>
          <div class="col-md-4 d-flex ftco-animate">
            <div class="blog-entry align-self-stretch">
              <a href="?page=blog" class="block-20 rounded" style="background-image: url('<?php echo $row['image']; ?>');">
              </a>
              <div class="text mt-3">
              	<div class="meta mb-2">
                  <div><a href="#"><?php echo $row['date']; ?></a></div>
                  <div><a href="#"><?php echo $row['author']; ?></a></div>
                  <div><a href="#" class="meta-chat"><span class="fa fa-comment"></span> <?php echo $row['comments']; ?></a></div>
                </div>
                <h3 class="heading"><a href="#"><?php echo $row['title']; ?></a></h3>
              </div>
            </div>
          </div>
          <?php endwhile; ?>
        </div>
        <div class="row mt-5">
          <div class="col text-center">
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
      </div>
    </section>