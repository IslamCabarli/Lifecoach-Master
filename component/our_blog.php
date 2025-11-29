 <?php
    include 'db.php';
    $query = $conn->query("SELECT * FROM our_blog ORDER BY id ");

    ?>
 <section class="ftco-section">
     <div class="container">
         <div class="row justify-content-center pb-5 mb-3">
             <div class="col-md-7 heading-section text-center ftco-animate">
                 <h2>Latest news from our blog</h2>
                 <span class="subheading">News & Blog</span>
             </div>
         </div>
         <div class="row d-flex">
             <?php
                while ($row = $query->fetch_assoc()) {?>
                <div class="col-md-4 d-flex ftco-animate">
                    <div class="blog-entry align-self-stretch">
                        <a href="#" class="block-20 rounded" style="background-image: url('<?php echo $row['image']; ?>');"></a>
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
                <?php
                }
                ?>
         </div>
     </div>
 </section>