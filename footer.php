<?php 
$footer_games=$conn->prepare("select * from game order by game_id desc limit 5");
$footer_games->execute();
$gamesF=$footer_games->fetchall();
$numF=$footer_games->rowcount();
?> <!-- Start Footer Area -->
        <footer class="footer-1">
            <div class="footer-area">
                <div class="container">
                    <div class="row">
                       <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="footer-content logo-footer">
                                <div class="footer-head">
                                    <div class="footer-logo">
                                    	<a class="footer-black-logo" href="index.php"><img src="img/main_bg.png" alt=""></a>
                                    </div>
                                    <p>
                                        Replacing a  maintains the amount of lines. When replacing a selection. help agencies to define their new business objectives and then create. Replacing a  maintains the amount of lines. 
                                    </p>
                                    <!--<div class="subs-feilds">
                                        <div class="suscribe-input">
                                            <input type="email" class="email form-control width-80" id="sus_email" placeholder="Type Email">
                                            <button type="submit" id="sus_submit" class="add-btn">Subscribe</button>
                                        </div>
                                    </div> -->
                                </div>
                            </div>
                        </div>
                        <!-- end single footer -->
                        <div class="col-md-3 col-sm-3 col-xs-12">
                            <div class="footer-content">
                                <div class="footer-head">
                                    <h4>Games list</h4>
                                    <ul class="footer-list">
                                        <?php foreach($gamesF as $footer){ ?>
                                        <li><a href="game-details.php?gd=<?php echo $footer['game_id'];?>"><?php echo $footer['game_title'];?></a></li>
                                        <?php } ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <!-- end single footer -->
                        <div class="col-md-3 hidden-sm col-xs-12">
                             <div class="footer-content last-content">
                                <div class="footer-head">
                                    <h4>Company</h4>
                                    <ul class="footer-list">
                                         <li><a href="about.php">About us</a></li>
                                        <li><a href="#">Customer Care</a></li>
                                       
                                        <li><a href="#">Privacy</a></li>
                                        <li><a href="#">Terms & Condition</a></li>
                                        <li><a href="contact.php">Contact us </a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 hidden-sm col-xs-12">
                            <div class="footer-content">
                                <div class="footer-head">
                                    <h4>Account</h4>
                                    <ul class="footer-list">
                                        <li><a href="login.php">Log In</a></li>
                                        <li><a href="signup.php">Register</a></li>
                                        
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- end single footer -->
                        
                    </div>
                </div>
            </div>
            <!-- Start Footer Bottom Area -->
            <div class="footer-area-bottom">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <div class="copyright">
                                <p>
                                    Copyright © <?php printf(date('Y')); ?>
                                    <a href="#">RPS</a> All Rights Reserved
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Footer Bottom Area -->
        </footer>
        <!-- End Footer Area -->
		
		<!-- all js here -->

		<!-- jquery latest version -->
		<script src="js/vendor/jquery-1.12.4.min.js"></script>
		<!-- bootstrap js -->
		<script src="js/bootstrap.min.js"></script>
		<!-- owl.carousel js -->
		<script src="js/owl.carousel.min.js"></script>
		<!-- magnific js -->
        <script src="js/magnific.min.js"></script>
        <!-- wow js -->
        <script src="js/wow.min.js"></script>
        <!-- meanmenu js -->
        <script src="js/jquery.meanmenu.js"></script>
		<!-- Form validator js -->
		<script src="js/form-validator.min.js"></script>
		<!-- plugins js -->
		<script src="js/plugins.js"></script>
		<!-- main js -->
		<script src="js/main.js"></script>
        <!-- form js -->
        <script src="js/jquery.form.js"></script>
        <script src="js/Chart.js"></script>
	</body>
</html>

<script>
    $(document).ready(function (e) {
    $('#imageform').on('submit',(function(e) {
        e.preventDefault();
        var formData = new FormData(this);

        $.ajax({
            type:'POST',
            url: "ajax-profileUpload.php",
            data:formData,
            contentType: false,
            processData: false,
            success:function(data){
                $('#previewImg').attr('src',data);
                $('#profileUpload').val('');
            }
        });
    }));

    $("#profileUpload").on("change", function() {
        $("#imageform").submit();
    });
})

     $(document).ready(function (e) {
    $('#coverForm').on('submit',(function(e) {
        e.preventDefault();
        var formData = new FormData(this);

        $.ajax({
            type:'POST',
            url: "ajax-coverupload.php",
            data:formData,
            contentType: false,
            processData: false,
            success:function(data){
                window.location.href="my-account.php";
            }
        });
    }));

    $("#uploadCover").on("change", function() {
        $("#coverForm").submit();
    });
})

</script>