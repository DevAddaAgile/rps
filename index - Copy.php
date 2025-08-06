<?php include('header.php');

$all_games=$conn->prepare("select * from game");
$all_games->execute();
$games=$all_games->fetchall();
$num=$all_games->rowcount();

  ?>
  <!-- Start Slider Area -->
        <div class="intro-area">
            <div class="bg-wrapper">
            	<img src="img/banner.jpg" class="hidden-xs" alt="">
                <img src="img/banner-mob.jpg" class="visible-xs" alt="">
            </div>
			
        </div> 
        <!-- End Slider Area -->
        <!-- Start Achivement area -->
        <div class="achivement-area bg-color area-padding-2">
            <div class="container">
                 <div class="row">
                    <div class="achivement-content">
                        <div class="col-md-4 col-sm-4 col-xs-12">
                            <!-- fun_text  -->
                            <div class="single-achive first-achive">
                                <div class="achive-image">
                                    <img src="img/rps_image/5.jpg" alt="">
                                </div>
                                <div class="achivement-text">
                                    <span class="achive-number">1200+</span>
                                    <h6>Live online</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-12">
                            <!-- fun_text  -->
                            <div class="single-achive second-achive">
                                <div class="achive-image">
                                    <img src="img/rps_image/5.jpg" alt="">
                                </div>
                                <div class="achivement-text">
                                    <span class="achive-number">29038+</span>
                                    <h6>Active Member</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-12">
                            <!-- fun_text  -->
                            <div class="single-achive">
                                <div class="achive-image">
                                    <img src="img/rps_image/5.jpg" alt="">
                                </div>
                                <div class="achivement-text">
                                    <span class="achive-number">2000K+</span>
                                    <h6>Daily Reward</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Achivement area -->
        <!-- Start About Area -->
        <div class="about-area bg-color-2 fix area-padding">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <div class="about-content">
                            <div class="about-images">
                                <img src="img/rps_image/2.jpg" alt="">
                                <span class="more-text">If you need know more about playdo <a href="#">Click here</a></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <div class="support-all">
                            <!-- Start services -->
                            <div class="support-services">
                                <img class="support-images" src="img/about/ab-icon.png" alt="">
                                <div class="support-content">
                                    <h4>Live online game</h4>
                                    <p>Replacing a  maintains the amount of lines. When replacing a selection. help agencies to define. define their new business objectives and then.</p>
                                </div>
                            </div>
                            <!-- Start services -->
                            <div class="support-services">
                                <img class="support-images" src="img/about/ab-icon2.png" alt="">
                                <div class="support-content">
                                    <h4>Instant Bonus</h4>
                                    <p>Replacing a  maintains the amount of lines. When replacing a selection. help agencies to define. define their new business objectives and then</p>
                                </div>
                            </div>
                            <!-- Start services -->
                            <div class="support-services last-content">
                                <img class="support-images" src="img/about/ab-icon6.png" alt="">
                                <div class="support-content">
                                    <h4>Live Support</h4>
                                    <p>Replacing a  maintains the amount of lines. When replacing a selection. help agencies to define. define their new business objectives and then.</p>
                                </div>
                            </div>
                        </div>
                        <!-- Start services -->
                    </div>
                 </div>
            </div>
        </div>
        <!-- End About Area -->
        <!-- Start Games Area -->
        <div class="games-area bg-color area-padding">
            <div class="container">
                <div class="row">
					<div class="col-md-12 col-sm-12 col-xs-12">
						<div class="section-headline text-center">
							<h3>Online games</h3>
							<p>Dummy text is also used to demonstrate the appearance of different typefaces and layouts</p>
						</div>
					</div>
				</div>
               <div class="row">
					<div class="all-games <?php if($num>3){ ?> games-carousel <?php } ?>">
                        <!-- single-games end-->
                        <?php foreach($games as $all){ ?>
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="single-games">
                                <a href="game-details.php?gd=<?= $all['game_id'];?>"><h4><?php print($all['game_title']);?></h4> 
                                <div class="games-img">
                                    <img src="upload/feature/<?= $all['game_feature_img'];?>" alt="">
                                </div></a>
                                <a class="games-btn" href="game-details.php?gd=<?= $all['game_id'];?>">View Details</a>
                            </div>
                        </div>
                        <?php } ?>
                        <!-- single-games end-->
					</div>
                </div>
            </div>
        </div>
        <!-- Games area End -->
        <!-- Start games Area -->
        <div class="games-play-area bg-color-2 area-padding">
            <div class="container">
                <div class="row">
					<div class="col-md-12 col-sm-12 col-xs-12">
						<div class="section-headline text-center">
							<h3>Games play</h3>
							<p>Dummy text is also used to demonstrate the appearance of different typefaces and layouts</p>
						</div>
					</div>
				</div>
                <div class="row">
					<!-- End single page -->
					<div class="col-md-12 col-sm-12 col-xs-12">
						<div class="tab-menu">
							 <!-- Nav tabs -->
							<ul class="nav nav-tabs" role="tablist">
								<li class="active">
								    <a href="#p-view-1" role="tab" data-toggle="tab">
							            <img class="cha-img" src="img/rps_image/5.jpg" alt="games image">
								        <span class="title-date">
								        	<span class="cha-title">Fierce Rem </span>
								            <span class="cha-bit">BT- 0.0234</span>
								        </span>
								    </a>
								</li>
								<li>
								    <a href="#p-view-2" role="tab" data-toggle="tab">
							            <img class="cha-img" src="img/rps_image/5.jpg" alt="games image">
								        <span class="title-date">
								        	<span class="cha-title">Snacks Run</span>
								            <span class="cha-bit">BT- 0.0234</span>
								        </span>
								    </a>
								</li>
								<li>
							        <a href="#p-view-3" role="tab" data-toggle="tab">
							            <img class="cha-img" src="img/rps_image/5.jpg" alt="games image">
								        <span class="title-date">
								        	<span class="cha-title">Pirates of sea</span>
								            <span class="cha-bit">BT- 0.0234</span>
								        </span>
								    </a>
								</li>
							</ul>
						</div>
					</div>
					<div class="col-md-12 col-sm-12 col-xs-12">
						<div class="tab-content">
							<div class="tab-pane active" id="p-view-1">
								<div class="tab-inner">
                                    <div class="Gaimer-zone row">
                                        <div class="col-md-4 col-sm-4 col-xs-12">
                                            <div class="gaimer-inner">
                                                <div class="gaimer-list">
                                                    <!-- single-gaimer-->
                                                    <div class="single-gaimer">
                                                        <img class="gaimer" src="img/icon/m1.png" alt="">
                                                        <div class="gaimer-content">
                                                            <h6>Andrew jonson</h6>
                                                            <span class="bit-mony">BT- 0.0234</span>
                                                        </div>
                                                    </div>
                                                    <!-- single-gaimer-->
                                                    <div class="single-gaimer">
                                                        <img class="gaimer" src="img/icon/m3.png" alt="">
                                                        <div class="gaimer-content">
                                                            <h6>Stepen Hopper</h6>
                                                            <span class="bit-mony">BT- 0.0234</span>
                                                        </div>
                                                    </div>
                                                    <!-- single-gaimer-->
                                                    <div class="single-gaimer">
                                                        <img class="gaimer" src="img/icon/m4.png" alt="">
                                                        <div class="gaimer-content">
                                                            <h6>Anderson</h6>
                                                            <span class="bit-mony">BT- 0.0234</span>
                                                        </div>
                                                    </div>
                                                    <!-- single-gaimer-->
                                                    <div class="single-gaimer">
                                                        <img class="gaimer" src="img/icon/m5.png" alt="">
                                                        <div class="gaimer-content">
                                                            <h6>Janiy capri</h6>
                                                            <span class="bit-mony">BT- 0.0234</span>
                                                        </div>
                                                    </div>
                                                    <!-- single-gaimer-->
                                                    <!-- single-gaimer-->
                                                    <div class="single-gaimer">
                                                        <img class="gaimer" src="img/icon/m6.png" alt="">
                                                        <div class="gaimer-content">
                                                            <h6>Lagisha</h6>
                                                            <span class="bit-mony">BT- 0.0234</span>
                                                        </div>
                                                    </div>
                                                    <!-- single-gaimer-->
                                                    <div class="single-gaimer last-content">
                                                        <img class="gaimer" src="img/icon/m7.png" alt="">
                                                        <div class="gaimer-content">
                                                            <h6>Ragner lorth</h6>
                                                            <span class="bit-mony">BT- 0.0234</span>
                                                        </div>
                                                    </div>
                                                    <!-- single-gaimer-->
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                            <div class="single-page">
                                                <div class="page-img">
                                                    <img src="img/rps_image/3.jpg" alt="">
                                                    <a class="play-btn" href="#">Play Now</a>
                                                </div>
                                            </div>
								        </div>
								    </div>
								</div>
				            </div>
							<div class="tab-pane" id="p-view-2">
								<div class="tab-inner">
									<div class="Gaimer-zone row">
                                        <div class="col-md-4 col-sm-4 col-xs-12">
                                            <div class="gaimer-inner">
                                                <div class="gaimer-list">
                                                    <!-- single-gaimer-->
                                                    <div class="single-gaimer">
                                                        <img class="gaimer" src="img/icon/m7.png" alt="">
                                                        <div class="gaimer-content">
                                                            <h6>Ragner lorth</h6>
                                                            <span class="bit-mony">BT- 0.0234</span>
                                                        </div>
                                                    </div>
                                                    <!-- single-gaimer-->
                                                    <div class="single-gaimer">
                                                        <img class="gaimer" src="img/icon/m6.png" alt="">
                                                        <div class="gaimer-content">
                                                            <h6>Lagisha</h6>
                                                            <span class="bit-mony">BT- 0.0234</span>
                                                        </div>
                                                    </div>
                                                    <!-- single-gaimer-->
                                                    <div class="single-gaimer">
                                                        <img class="gaimer" src="img/icon/m4.png" alt="">
                                                        <div class="gaimer-content">
                                                            <h6>Anderson</h6>
                                                            <span class="bit-mony">BT- 0.0234</span>
                                                        </div>
                                                    </div>
                                                    <!-- single-gaimer-->
                                                    <div class="single-gaimer">
                                                        <img class="gaimer" src="img/icon/m5.png" alt="">
                                                        <div class="gaimer-content">
                                                            <h6>Janiy capri</h6>
                                                            <span class="bit-mony">BT- 0.0234</span>
                                                        </div>
                                                    </div>
                                                    <!-- single-gaimer-->
                                                    <div class="single-gaimer">
                                                        <img class="gaimer" src="img/icon/m3.png" alt="">
                                                        <div class="gaimer-content">
                                                            <h6>Stepen Hopper</h6>
                                                            <span class="bit-mony">BT- 0.0234</span>
                                                        </div>
                                                    </div>
                                                    <!-- single-gaimer-->
                                                    <div class="single-gaimer last-content">
                                                        <img class="gaimer" src="img/icon/m1.png" alt="">
                                                        <div class="gaimer-content">
                                                            <h6>Andrew jonson</h6>
                                                            <span class="bit-mony">BT- 0.0234</span>
                                                        </div>
                                                    </div>
                                                    <!-- single-gaimer-->
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                            <div class="single-page">
                                                <div class="page-img">
                                                    <img src="img/games/b2.jpg" alt="">
                                                    <a class="play-btn" href="#">Play Now</a>
                                                </div>
                                            </div>
								        </div>
								    </div>
								</div>
							</div>
							<div class="tab-pane" id="p-view-3">
								<div class="tab-inner">
									<div class="Gaimer-zone row">
                                        <div class="col-md-4 col-sm-4 col-xs-12">
                                            <div class="gaimer-inner">
                                                <div class="gaimer-list">
                                                    <!-- single-gaimer-->
                                                    <div class="single-gaimer">
                                                        <img class="gaimer" src="img/icon/m1.png" alt="">
                                                        <div class="gaimer-content">
                                                            <h6>Andrew jonson</h6>
                                                            <span class="bit-mony">BT- 0.0234</span>
                                                        </div>
                                                    </div>
                                                    <!-- single-gaimer-->
                                                    <div class="single-gaimer">
                                                        <img class="gaimer" src="img/icon/m3.png" alt="">
                                                        <div class="gaimer-content">
                                                            <h6>Stepen Hopper</h6>
                                                            <span class="bit-mony">BT- 0.0234</span>
                                                        </div>
                                                    </div>
                                                    <!-- single-gaimer-->
                                                    <div class="single-gaimer">
                                                        <img class="gaimer" src="img/icon/m4.png" alt="">
                                                        <div class="gaimer-content">
                                                            <h6>Anderson</h6>
                                                            <span class="bit-mony">BT- 0.0234</span>
                                                        </div>
                                                    </div>
                                                    <!-- single-gaimer-->
                                                    <div class="single-gaimer">
                                                        <img class="gaimer" src="img/icon/m5.png" alt="">
                                                        <div class="gaimer-content">
                                                            <h6>Janiy capri</h6>
                                                            <span class="bit-mony">BT- 0.0234</span>
                                                        </div>
                                                    </div>
                                                    <!-- single-gaimer-->
                                                    <!-- single-gaimer-->
                                                    <div class="single-gaimer">
                                                        <img class="gaimer" src="img/icon/m6.png" alt="">
                                                        <div class="gaimer-content">
                                                            <h6>Lagisha</h6>
                                                            <span class="bit-mony">BT- 0.0234</span>
                                                        </div>
                                                    </div>
                                                    <!-- single-gaimer-->
                                                    <div class="single-gaimer last-content">
                                                        <img class="gaimer" src="img/icon/m7.png" alt="">
                                                        <div class="gaimer-content">
                                                            <h6>Ragner lorth</h6>
                                                            <span class="bit-mony">BT- 0.0234</span>
                                                        </div>
                                                    </div>
                                                    <!-- single-gaimer-->
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-8 col-sm-8 col-xs-12">
                                            <div class="single-page">
                                                <div class="page-img">
                                                    <img src="img/games/b3.jpg" alt="">
                                                    <a class="play-btn" href="#">Play Now</a>
                                                </div>
                                            </div>
								        </div>
								    </div>
								</div>
							</div>
						</div>
					</div>
					<!-- end column -->
				</div>
				<!-- end Row -->
            </div>
        </div>
        <!-- End games end -->
        <!--Start payment-history area -->
        <div class="payment-history-area bg-color fix area-padding">
            <div class="container">
                <div class="row">
					<div class="col-md-12 col-sm-12 col-xs-12">
						<div class="section-headline text-center">
							<h3>Games history</h3>
							<p>Dummy text is also used to demonstrate the appearance of different typefaces and layouts</p>
						</div>
					</div>
				</div>
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="deposite-content">
                            <div class="diposite-box">
                                <div class="deposite-table">
                                    <table>
                                        <tr>
                                            <th>Name</th>
                                            <th>Code Id</th>
                                            <th>Games</th>
                                            <th>Level</th>
                                            <th>Reward</th>
                                            <th>Games ID</th>
                                        </tr>
                                        <tr>
                                           <td><img src="img/icon/m.png" alt="">Ragner Lorth</td>
                                            <td>EmI-76076</td>
                                            <td>Redline</td>
                                            <td>Level-122</td>
                                            <td>00.83 BTC</td>
                                            <td>BTC-0.02</td>
                                        </tr>
                                        <tr>
                                           <td><img src="img/icon/m1.png" alt="">Adams jems</td>
                                            <td>EmI-65342</td>
                                            <td>Danger war</td>
                                            <td>Level-132</td>
                                            <td>00.83 BTC</td>
                                            <td>BTC-0.02</td>
                                        </tr>
                                        <tr>
                                           <td><img src="img/icon/m2.png" alt="">Admond sayhel</td>
                                            <td>EmI-20053</td>
                                            <td>Casino</td>
                                            <td>Level-153</td>
                                            <td>00.83 BTC</td>
                                            <td>BTC-0.02</td>
                                        </tr>
                                        <tr>
                                           <td><img src="img/icon/m3.png" alt="">Jecky chen</td>
                                            <td>EmI-60754</td>
                                            <td>Redline</td>
                                            <td>Level-92</td>
                                            <td>00.83 BTC</td>
                                            <td>BTC-0.02</td>
                                        </tr>
                                        <tr>
                                           <td><img src="img/icon/m4.png" alt="">Junior mlind</td>
                                            <td>EmI-76076</td>
                                            <td>Casino</td>
                                            <td>Level-88</td>
                                            <td>00.83 BTC</td>
                                            <td>BTC-0.02</td>
                                        </tr>
                                        <tr>
                                           <td><img src="img/icon/m5.png" alt="">Andrew kolin</td>
                                            <td>EmI-76076</td>
                                            <td>Dicks game</td>
                                            <td>Level-184</td>
                                            <td>00.83 BTC</td>
                                            <td>BTC-0.02</td>
                                        </tr>
                                        <tr>
                                           <td><img src="img/icon/m6.png" alt="">Anjel loyel</td>
                                            <td>EmI-76076</td>
                                            <td>Redline</td>
                                            <td>Level-102</td>
                                            <td>00.83 BTC</td>
                                            <td>BTC-0.02</td>
                                        </tr>
                                        <tr>
                                           <td><img src="img/icon/m7.png" alt="">Jenefer july</td>
                                            <td>EmI-76076</td>
                                            <td>Redline</td>
                                            <td>Level-102</td>
                                            <td>00.83 BTC</td>
                                            <td>BTC-0.02</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End payment-history area -->
        <!-- Start Affiliate Area -->
        <div class="work-proses fix bg-color area-padding-2">
			<div class="container">
			    <div class="row">
					<div class="col-md-12 col-sm-12 col-xs-12">
						<div class="section-headline text-center">
                            <h3>Referral bonus level</h3>
                            <p>Help agencies to define their new business objectives and then create professional software.</p>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12 col-sm-12 col-xs-12">
						<div class="row">
							<div class="work-proses-inner text-center">
							    <div class="col-md-4 col-sm-4 col-xs-12">
                                    <div class="single-proses">
                                        <div class="proses-content">
                                            <div class="proses-icon point-blue">
                                                <span class="point-view">01</span>
                                                <a href="#"><i class="ti-briefcase"></i></a>
                                            </div>
                                            <div class="proses-text">
                                                <h4>Level 01 instant 10% Bonus reward</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End column -->
                                <div class="col-md-4 col-sm-4 col-xs-12">
                                    <div class="single-proses">
                                        <div class="proses-content">
                                            <div class="proses-icon point-orange">
                                               <span class="point-view">02</span>
                                                <a href="#"><i class="ti-layers"></i></a>
                                            </div>
                                            <div class="proses-text">
                                                <h4>Level 02 instant 20% Bonus reward</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End column -->
                                <div class="col-md-4 col-sm-4 col-xs-12">
                                    <div class="single-proses last-item">
                                        <div class="proses-content">
                                            <div class="proses-icon point-green">
                                               <span class="point-view">03</span>
                                                <a href="#"><i class="ti-bar-chart-alt"></i></a>
                                            </div>
                                            <div class="proses-text">
                                                <h4>Level 03 instant 30% Bonus reward</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End column -->
							</div>
						</div>
                    </div>
				</div>
			</div>
		</div>
        <!-- End Affiliate Area -->
        <!-- Start Overview Area -->
        <div class="overview-area bg-color-2 fix area-padding">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="overview-content">
                            <div class="overview-images">
                                <img src="img/rps_image/4.jpg" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="overview-text">
                            <h3>Playing games winning instant award and Bonus </h3>
						    <p>Replacing a  maintains the amount of lines. When replacing a selection. help agencies to define their new business objectives and then create</p>
                            <ul>
                               <li><a href="#">Innovation idea latest business tecnology</a></li>
                                <li><a href="#">Digital content marketing online clients plateform</a></li>
                                <li><a href="#">Safe secure services for you online email account</a></li>
                            </ul>
                            <a class="overview-btn" href="#">Signup today</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Overview Area -->
        <!-- Start Blog Area-->
        <div class="blog-area fix bg-color area-padding-2">
            <div class="container">
                <div class="row">
					<div class="col-md-12 col-sm-12 col-xs-12">
						<div class="section-headline text-center">
                            <h3>Games world news</h3>
							<p>Dummy text is also used to demonstrate the appearance of different typefaces and layouts</p>
						</div>
					</div>
				</div>
                <div class="row">
                    <div class="blog-grid home-blog">
                        <!-- Start single blog -->
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="single-blog">
                               <div class="blog-image">
									<a class="image-scale" href="#">
										<img src="img/blog/b1.jpg" alt="">
									</a>
								</div>
                                <div class="blog-content">
                                   <div class="blog-meta">
                                        <span class="admin-type">
                                            <i class="fa fa-user"></i>
                                            Admin
                                        </span>
                                        <span class="date-type">
                                            <i class="fa fa-calendar"></i>
                                            20 july, 2019
                                        </span>
                                        <span class="comments-type">
                                            <i class="fa fa-comment-o"></i>
                                            13
                                        </span>
                                    </div>
                                    <a href="#">
                                        <h4>Creative games design clients response is better</h4>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <!-- End single blog -->
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="single-blog">
                                <div class="blog-content">
                                   <div class="blog-meta">
                                       <span class="admin-type">
                                            <i class="fa fa-user"></i>
                                            Admin
                                        </span>
                                        <span class="date-type">
                                           <i class="fa fa-calendar"></i>
                                            13 may, 2018
                                        </span>
                                        <span class="comments-type">
                                            <i class="fa fa-comment-o"></i>
                                            16
                                        </span>
                                    </div>
                                    <a href="#">
                                        <h4>Games development is a best work in future world</h4>
                                    </a>
                                </div>
                                <div class="blog-image">
									<a class="image-scale" href="#">
										<img src="img/blog/b2.jpg" alt="">
									</a>
								</div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="single-blog">
                                <div class="blog-image">
									<a class="image-scale" href="#">
										<img src="img/blog/b3.jpg" alt="">
									</a>
								</div>
                                <div class="blog-content">
                                   <div class="blog-meta">
                                        <span class="admin-type">
                                            <i class="fa fa-user"></i>
                                            Admin
                                        </span>
                                        <span class="date-type">
                                           <i class="fa fa-calendar"></i>
                                            24 april, 2019
                                        </span>
                                        <span class="comments-type">
                                            <i class="fa fa-comment-o"></i>
                                            07
                                        </span>
                                    </div>
                                    <a href="#">
                                        <h4>You can trust me and playing with best win</h4>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <!-- End single blog -->
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="single-blog">
                                <div class="blog-content">
                                    <div class="blog-meta">
                                        <span class="admin-type">
                                            <i class="fa fa-user"></i>
                                            Admin
                                        </span>
                                        <span class="date-type">
                                           <i class="fa fa-calendar"></i>
                                            28 june, 2019
                                        </span>
                                        <span class="comments-type">
                                            <i class="fa fa-comment-o"></i>
                                            32
                                        </span>
                                    </div>
                                    <a href="#">
                                        <h4>Games playerwant to be benifit pateform games.</h4>
                                    </a>
                                </div>
                                <div class="blog-image">
									<a class="image-scale" href="#">
										<img src="img/blog/b4.jpg" alt="">
									</a>
								</div> 
                            </div>
                        </div>
                        <!-- End single blog -->
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="single-blog">
                                <div class="blog-image">
									<a class="image-scale" href="#">
										<img src="img/blog/b5.jpg" alt="">
									</a>
								</div>
                                <div class="blog-content">
                                    <div class="blog-meta">
                                        <span class="admin-type">
                                            <i class="fa fa-user"></i>
                                            Admin
                                        </span>
                                        <span class="date-type">
                                           <i class="fa fa-calendar"></i>
                                            28 june, 2019
                                        </span>
                                        <span class="comments-type">
                                            <i class="fa fa-comment-o"></i>
                                            32
                                        </span>
                                    </div>
                                    <a href="#">
                                        <h4>Games player man want to be win any game</h4>
                                    </a>
                                </div> 
                            </div>
                        </div>
                        <!-- End single blog -->
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="single-blog">
                                <div class="blog-content">
                                    <div class="blog-meta">
                                        <span class="admin-type">
                                            <i class="fa fa-user"></i>
                                            Admin
                                        </span>
                                        <span class="date-type">
                                           <i class="fa fa-calendar"></i>
                                            28 june, 2019
                                        </span>
                                        <span class="comments-type">
                                            <i class="fa fa-comment-o"></i>
                                            32
                                        </span>
                                    </div>
                                    <a href="#">
                                        <h4>Games developer must complete thier</h4>
                                    </a>
                                </div>
                                <div class="blog-image">
									<a class="image-scale" href="#">
										<img src="img/blog/b6.jpg" alt="">
									</a>
								</div>
                            </div>
                        </div>
                        <!-- End single blog -->
                    </div>
                </div>
                <!-- End row -->
            </div>
        </div>
        <!-- End Blog Area-->
        <!-- Start Payments Area -->
        <div class="payment-area bg-color">
            <div class="container">
               <div class="row">
					<div class="inner-payment">
					    <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="section-headline text-center">
                                <h3>Games Partner</h3>
                                <p>Dummy text is also used to demonstrate the appearance of different typefaces and layouts</p>
                            </div>
                        </div>
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="card-list">
                                <div class="single-card">
                                    <a href="#"><img src="img/brand/1.png" alt=""></a>
                                </div>
                                <div class="single-card">
                                    <a href="#"><img src="img/brand/2.png" alt=""></a>
                                </div>
                                <div class="single-card">
                                    <a href="#"><img src="img/brand/3.png" alt=""></a>
                                </div>
                                <div class="single-card">
                                    <a href="#"><img src="img/brand/4.png" alt=""></a>
                                </div>
                                <div class="single-card">
                                    <a href="#"><img src="img/brand/5.png" alt=""></a>
                                </div>
                            </div>
                        </div>
					</div>
                </div>
            </div>
        </div>
        <!-- End Payments Area -->
<?php require 'footer.php';?>