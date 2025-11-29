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
            include 'db.php';
            $query = $conn->query("SELECT * FROM team");
            while ($row = $query->fetch_assoc()) {
                echo '
                <div class="col-md-6 col-lg-3 ftco-animate">
                    <div class="staff">
                        <div class="img-wrap d-flex align-items-stretch">
                            <div class="img align-self-stretch" style="background-image: url(' . $row['image'] . ');"></div>
                        </div>
                        <div class="text pt-3 px-3 pb-4 text-center">
                            <h3>' . $row['name'] . '</h3>
                            <span class="position mb-2">' . $row['position'] . '</span>
                            <div class="faded">
                                <p>' . $row['description'] . '</p>
                                <ul class="ftco-social text-center">
                                    <li><a href="' . $row['twitter'] . '"><span class="fa fa-twitter"></span></a></li>
                                    <li><a href="' . $row['facebook'] . '"><span class="fa fa-facebook"></span></a></li>
                                    <li><a href="' . $row['google'] . '"><span class="fa fa-google"></span></a></li>
                                    <li><a href="' . $row['instagram'] . '"><span class="fa fa-instagram"></span></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                ';
            }
            ?>
        </div>
    </div>
</section>
