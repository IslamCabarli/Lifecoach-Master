   <?php
    include 'db.php';
    $sql = "SELECT * FROM call_to_action";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    ?>

   <section class="intro py-5 bg-light">
       <div class="container">
           <div class="row">
               <div class="col-md-4">
                   <div class="intro-box w-100 d-flex">
                       <div class="icon d-flex align-items-center justify-content-center">
                           <span class="fa fa-phone"></span>
                       </div>
                       <div class="text pl-3">
                           <h4 class="mb-0">Call us: <?php echo $row['phone']; ?></h4>
                           <span><?php echo $row['address']; ?></span>
                       </div>
                   </div>
               </div>
               <div class="col-md-4">
                   <div class="intro-box w-100 d-flex">
                       <div class="icon d-flex align-items-center justify-content-center">
                           <span class="fa fa-clock-o"></span>
                       </div>
                       <div class="text pl-3">
                           <h4 class="mb-0"><?php echo $row['opening_title']; ?></h4>
                           <span><?php echo $row['opening_hours']; ?></span>
                       </div>
                   </div>
               </div>
               <div class="col-md-4">
                   <div class="intro-box w-100">
                       <p class="mb-0"><a href="#" class="btn btn-primary"><?php echo $row['button_text']; ?></a></p>
                   </div>
               </div>
           </div>
       </div>
   </section>