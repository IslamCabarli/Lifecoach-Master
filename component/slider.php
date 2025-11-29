    <?php
    include 'db.php';
    $sql = "SELECT * FROM sliders";
    $result = $conn->query($sql);
    ?>
    
    <div class="hero-wrap">
        
    	<div class="home-slider owl-carousel">
            <?php while($row = $result->fetch_assoc()): ?>
    			<div class="slider-item" style="background-image:url(<?php echo $row['image']; ?>);">
    				<div class="overlay"></div>
    				<div class="container">
    					<div class="row no-gutters slider-text align-items-center justify-content-center">
    						<div class="col-md-10 ftco-animate">
    							<div class="text w-100 text-center">
    								<h2><?php echo $row['title']; ?></h2>
    							<h1 class="mb-4"><?php echo $row['subtitle']; ?></h1>
    							<p><a href="#" class="btn btn-white"><?php echo $row['button_text']; ?></a></p>
    						</div>
    					</div>
    				</div>
    			</div>
    		</div>
            <?php endwhile; ?>
    	</div>

    		