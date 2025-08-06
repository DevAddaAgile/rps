<?php include 'script.php'; 

if(isset($_SESSION['user_id'])){
    $wallet = $conn->prepare("SELECT * FROM users WHERE user_id=?");
    $wallet->execute(array($_SESSION['user_id']));
    $wallet = $wallet->fetch();
}


?>
<!doctype html>
<html class="no-js" lang="en">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="x-ua-compatible" content="ie=edge">
		<title>RPS Girls Molli</title>
		<meta name="description" content="">
		<meta name="viewport" content="width=device-width, initial-scale=1">

		<!-- favicon -->		
		<link rel="shortcut icon" type="image/x-icon" href="img/icon.png">

		<!-- all css here -->

		<!-- bootstrap v3.3.6 css -->
		<link rel="stylesheet" href="css/bootstrap.min.css">
		<!-- owl.carousel css -->
		<link rel="stylesheet" href="css/owl.carousel.css">
		<link rel="stylesheet" href="css/owl.transitions.css">
       <!-- Animate css -->
        <link rel="stylesheet" href="css/animate.css">
        <!-- meanmenu css -->
        <link rel="stylesheet" href="css/meanmenu.min.css">
		<!-- font-awesome css -->
		<link rel="stylesheet" href="css/font-awesome.min.css">
		<link rel="stylesheet" href="css/themify-icons.css">
		<!-- magnific css -->
        <link rel="stylesheet" href="css/magnific.min.css">
		<!-- style css -->
		<link rel="stylesheet" href="css/style.css">
		<!-- responsive css -->
		<link rel="stylesheet" href="css/responsive.css">

		<!-- modernizr css -->
		<script src="js/vendor/modernizr-2.8.3.min.js"></script>
	</head>
		<body>

		<!--[if lt IE 8]>
			<p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
		<![endif]-->

        <!--<div id="preloader"></div> -->
        <header class="header-one">
            <!-- Start top bar -->
            <div class="topbar-area">
                <div class="container">
                    <div class="row">
                        <div class=" col-md-8 col-sm-8 col-xs-12 hidden-xs">
                            <div class="topbar-left">
                                <ul>
                                    <li><a href="#"><i class="fa fa-envelope"></i> info@rpsgirlsmolli.com</a></li>
                                    <!--<li><a href="#"><i class="fa fa-clock-o"></i> Live support</a></li> -->
                                </ul>  
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-12">
                            <div class="topbar-right">
								<ul>
                                    <?php if(isset($_SESSION['user_id'])){ ?>
                                    <li><a href="my-account.php"><i class="fa fa-user"></i> Welcome <?php print($_SESSION['user_name']);?></a>
                                    </li>
                                     <?php 
                                      /*  if($wallet['wallet_balance']!=''){
                                        ?>
                                    <li><a href="wallet.php"><i class="fa fa-dollar"></i> <?= number_format($wallet['wallet_balance']);?></a></li>
                                <?php } else{ ?> 
                                    <li><a href="wallet.php"><i class="fa fa-dollar"></i> 0</a></li>
                                <?php  } */ ?> 
                                    <li><a href="logout.php"><i class="fa fa-sign-out"></i> Logout</a></li>
                                    <?php } else{ ?>
                                    <li><a href="login.php"><img src="img/icon/login.png" alt="">Login</a></li>
                                    <li><a href="signup.php"><img src="img/icon/login.png" alt="">Register</a></li>
                                <?php } ?>
                                </ul>
							</div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End top bar -->
            <!-- header-area start -->
            <div id="sticker" class="header-area hidden-xs">
                <div class="container">
                    <div class="row">
                        <!-- logo start -->
                        <div class="col-md-2 col-sm-2">
                            <div class="logo">
                                <!-- Brand -->
                                <a class="navbar-brand " href="index.php">
                                    <img src="img/main_bg.png" alt="">
                                </a>
                            </div>
                            <!-- logo end -->
                        </div>
                        <div class="col-md-10 col-sm-10">
                            <div class="header-right-link">
                                <!-- search option end -->
								<a class="s-menu" href="games.php">Let's Play</a>
                            </div>
                            <!-- mainmenu start -->
                            <nav class="navbar navbar-default">
                                <div class="collapse navbar-collapse" id="navbar-example">
                                    <div class="main-menu">
                                        <ul class="nav navbar-nav navbar-right">
                                            <li><a class="pagess" href="index.php">Home</a>
                                            </li>
                                            <li><a class="pagess" href="games.php">New Games</a></li>
                                            <li><a class="pagess" href="best-games.php">Best Games</a></li>
                                            <li><a class="pagess" href="popular-games.php">Popular Games</a></li>
                                            <!--<li><a class="pagess" href="#">Blog</a>
                                                <ul class="sub-menu">
                                                    <li><a href="blog.php">Blog grid</a></li>
                                                    <li><a href="blog-sidebar.php">Blog Sidebar</a></li>
                                                    <li><a href="blog-details.php">Blog Details</a></li>
                                                </ul>
                                            </li> -->
                                            <li><a href="content-creator.php">Content Creator</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </nav>
                            <!-- mainmenu end -->
                        </div>
                    </div>
                </div>
            </div>
            <!-- header-area end -->
            <!-- mobile-menu-area start -->
            <div class="mobile-menu-area hidden-lg hidden-md hidden-sm">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mobile-menu">
                                <div class="logo">
                                    <a href="index.php"><img src="img/main_bg.png" alt="" /></a>
                                </div>
                                <nav id="dropdown">
                                    <ul>
                                        <li><a class="pagess" href="index.php">Home</a>
                                        </li>
                                        <li><a class="pagess" href="games.php">New Games</a></li>
                                        <li><a class="pagess" href="best-games.php">Best Games</a>
                                        </li>
                                        <li><a class="pagess" href="popular-games.php">Popular Games</a>
                                        </li>
                                        <!--<li><a class="pagess" href="#">Blog</a>
                                            <ul class="sub-menu">
                                                <li><a href="blog.php">Blog grid</a></li>
                                                <li><a href="blog-sidebar.php">Blog Sidebar</a></li>
                                                <li><a href="blog-details.php">Blog Details</a></li>
                                            </ul>
                                        </li>-->
                                        <li><a href="content-creator.php">Content Creator</a></li>
                                    </ul>
                                </nav>
                            </div>					
                        </div>
                    </div>
                </div>
            </div>
            <!-- mobile-menu-area end -->		
        </header>
        <!-- header end -->