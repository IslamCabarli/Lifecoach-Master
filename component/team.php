<?php
include 'db.php';
$query = $conn->query("SELECT * FROM team");
?>

<section class="ftco-section bg-light">
		<div class="container">
			<div class="row justify-content-center pb-5 mb-3">
				<div class="col-md-7 heading-section text-center ftco-animate">
					<h2>Our Life Coach</h2>
					<span class="subheading">Team &amp; Staff</span>
				</div>
			</div>
			<div class="row">
                <?php 
                foreach($query as $row) { ?>
				<div class="col-md-6 col-lg-3 ftco-animate">
					<div class="staff">
						<div class="img-wrap d-flex align-items-stretch">
							<div class="img align-self-stretch" style="background-image: url(<?php echo $row['image']; ?>);"></div>
						</div>
						<div class="text pt-3 px-3 pb-4 text-center">
							<h3><?php echo $row['name']; ?></h3>
							<span class="position mb-2"><?php echo $row['position']; ?></span>
							<div class="faded">
								<p><?php echo $row['description']; ?></p>
								<ul class="ftco-social text-center">
									<li class="ftco-animate"><a href="<?php echo $row['twitter']; ?>" class="d-flex align-items-center justify-content-center"><span class="fa fa-twitter"></span></a></li>
									<li class="ftco-animate"><a href="<?php echo $row['facebook']; ?>" class="d-flex align-items-center justify-content-center"><span class="fa fa-facebook"></span></a></li>
									<li class="ftco-animate"><a href="<?php echo $row['google']; ?>" class="d-flex align-items-center justify-content-center"><span class="fa fa-google"></span></a></li>
									<li class="ftco-animate"><a href="<?php echo $row['instagram']; ?>" class="d-flex align-items-center justify-content-center"><span class="fa fa-instagram"></span></a></li>
								</ul>
							</div>
						</div>
					</div>
				</div>
                <?php
                }
                ?>
			</div>
		</div>
	</section>

