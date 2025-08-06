<?php include('header.php');

$all_games=$conn->prepare("select * from game order by game_id desc");
$all_games->execute();
$games=$all_games->fetchall();
$num=$all_games->rowcount();

$all_games1=$conn->prepare("select * from game order by game_id desc limit 5");
$all_games1->execute();
$games1=$all_games1->fetchall();
$num1=$all_games1->rowcount();

$all_games2=$conn->prepare("select * from game order by game_id asc limit 5");
$all_games2->execute();
$games2=$all_games2->fetchall();
$num2=$all_games2->rowcount();

$all_games3=$conn->prepare("select * from game order by game_id desc limit 5");
$all_games3->execute();
$games3=$all_games3->fetchall();
$num3=$all_games3->rowcount();

if(!isset($_SESSION['user_id'])){

    $users1=$conn->prepare("select * from users where usertype=? and hide_profile=? order by user_id desc");
    $users1->execute(array(2,0));
    $users=$users1->fetchall();
    $num=$users1->rowcount();

}
else{
    $users1=$conn->prepare("select * from users where usertype=? and user_id!=? and hide_profile=? order by user_id desc");
    $users1->execute(array(2,$_SESSION['user_id'],0));
    $users=$users1->fetchall();
    $num=$users1->rowcount();
}

  ?>
  <style type="text/css">
      @media (min-width:768px)
      {
        .p0{ padding: 0  }
      }
      @media (max-width:767px)
      {
        .p0-xs{ padding: 0  }
      }
      .modal-body{
        background: #d5057f;
      }
      .modal{
        margin-top: 50px;
      }
      .modal-content{background: none;}
      .btn-popup{background: #1E1D32;color: #fff;padding: 15px 25px;font-size: 22px;border: none;}
      .pop-img{border-radius: 100px;}
  </style>
  <!-- Start Slider Area -->
        <div class="intro-area">
            <div class="bg-wrapper">
                <div class="container-fluid p0">
                <div class="row">
                    
                     <div class="col-md-8 pr-0 p0-xs"><img src="img/banner.jpg" class="hidden-xs" alt="" style="height: 570px; width: 100%;">
                <img src="img/banner-mob.jpg" class="visible-xs" alt="" style="width: 100%"></div>
                <div class="col-md-4 pl-0"><img src="img/gif1.gif" class="hidden-xs" alt=""><img src="img/gif2.gif" class="hidden-xs"  alt=""></div>
                      
                </div>
                <div class="row visible-xs">
                    <div class="col-xs-6" style="padding: 0"><img src="img/gif1.gif" class="img-responsive" alt="" style="height: 130px"></div>
                    <div class="col-xs-6" style="padding: 0"><img src="img/gif2.gif" class="img-responsive"  alt="" style="height: 130px"></div>
                </div>
            	</div>
            </div>
			
        </div> 
        <!-- End Slider Area -->
        <!-- Start Achivement area -->
        <div class="achivement-area bg-color area-padding-2 hidden-xs">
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
        
        <div class="games-area bg-color area-padding">
            <div class="container">
                <div class="row">
					<div class="col-md-12 col-sm-12 col-xs-12">
						<div class="section-headline text-center">
							<h3>New Games</h3>
							<!--<p>Dummy text is also used to demonstrate the appearance of different typefaces and layouts</p> -->
						</div>
					</div>
				</div>
               <div class="row">
					<div class="all-games">
                        
  <?php foreach($games as $all){ ?>
                        <div class="col-md-3 col-sm-6 col-xs-6">
                            <div class="single-games">
                                <a href="game-details.php?gd=<?= $all['game_id'];?>">
                                <div class="games-img">
                                    <img src="upload/feature/<?= $all['game_feature_img'];?>" alt="">
                                </div></a>
                                <!--<a class="games-btn" href="#">View Details</a> -->
                            </div>
                            <h4 class="text-center myh4" style="background:#d5057f; font-size: 16px"><a href="game-details.php?gd=<?= $all['game_id'];?>"><?php echo $all['game_title'];?></h4> 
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
							<h3>Top Content Creator</h3>
						
						</div>
					</div>
				</div>
                <div class="row">
                    <?php foreach($users as $user){ ?>
                    <div class="col-md-3 col-sm-3 col-xs-6">
                        <div class="single-user text-center">
                            <?php if($user['image']!=''){ ?>
                            <a href="user-profile.php?username=<?php echo $user['username'];?>"><img src="upload/user/<?php echo $user['image'];?>"></a>
                        <?php }else{ ?>
                            <a href="user-profile.php?username=<?php echo $user['username'];?>"><img src="img/avatar.png"></a>
                        <?php } ?>
                            <h4><a href="user-profile.php?username=<?php echo $user['username'];?>"><?php echo $user['name'];?></a></h4>
                        </div>
                    </div>
                <?php } ?>
                    
					<!-- End single page -->
					</div>
				<!-- end Row -->
            </div>
        </div>
        <!-- End games end -->
        <!--Start payment-history area -->
        <div class="payment-history-area bg-color fix area-padding">
            <div class="container">
                
                <div class="row">
                    <div class="col-md-4 col-sm-4 col-xs-12">
                        <h3>Best Games</h3>
                        <div class="deposite-content">
                            <div class="diposite-box">
                                <div class="deposite-table">
                                    <table>
                                        <?php foreach($games1 as $best){ ?>
                                        <tr>
                                           <td><a href="game-details.php?gd=<?php echo $best['game_id'];?>" ><img src="upload/feature/<?php echo $best['game_feature_img'];?>" alt="" style="height: 40px; width: 40px; border-radius: 100%"><?php echo $best['game_title'];?></td>
                                            
                                        </tr>
                                    <?php } ?>
                                        
                                        
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-4 col-xs-12">
                        <h3>Popular Games</h3>
                        <div class="deposite-content">
                            <div class="diposite-box">
                                <div class="deposite-table">
                                    <table>
                                        <?php foreach($games2 as $popular){ ?>
                                        <tr>
                                           <td><a href="game-details.php?gd=<?php echo $popular['game_id'];?>" ><img src="upload/feature/<?php echo $popular['game_feature_img'];?>" alt="" style="height: 40px; width: 40px; border-radius: 100%"><?php echo $popular['game_title'];?></td>
                                            
                                        </tr>
                                    <?php } ?>
                                        
                                        
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-4 col-xs-12">
                        <h3>Most Played Games</h3>
                        <div class="deposite-content">
                            <div class="diposite-box">
                                <div class="deposite-table">
                                    <table>
                                         <?php foreach($games3 as $most){ ?>
                                        <tr>
                                           <td><a href="game-details.php?gd=<?php echo $most['game_id'];?>" ><img src="upload/feature/<?php echo $most['game_feature_img'];?>" alt="" style="height: 40px; width: 40px; border-radius: 100%"><?php echo $most['game_title'];?></td>
                                            
                                        </tr>
                                    <?php } ?>
                                        
                                        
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
        
        <!-- End Affiliate Area -->
        <!-- Start Overview Area -->
        <div class="overview-area bg-color-2 fix area-padding">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="col-sm-6 pr-0"><img src="img/rps_image/6.jpg" alt=""></div>
                        <div class="col-sm-6 pl-0"><img src="img/rps_image/3.jpg" alt=""></div>
                        <div class="col-sm-6 pr-0"><img src="img/rps_image/4.jpg" alt=""></div>
                        <div class="col-sm-6 pl-0"><img src="img/rps_image/2.jpg" alt=""></div>
                        
                    </div>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="overview-text" style="margin: 0">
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

<div class="container">        
          <!-- Modal -->
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12">
                <img src="img/avatar.png" class="center-block pop-img">
                <h2 class="text-center">Age Verification</h2>
                <h3 class="text-center">Sex Games is an adult community that contains age restricted content.</h3>
                <h3 class="text-center">You must be 18 years old or over to enter.</h3>
                <center><button class="btn-popup" id="btn-pop" type="button">I am 18 or older - Enter</button></center>
            </div>
          </div>
        </div>
      </div>
      
    </div>
  </div>
</div>
       
       
        <!-- End Payments Area -->
<?php include 'footer.php';?>

<script>
    $(document).ready(function(){
        if(localStorage.getItem('#myModal')!=='true'){
            $('#myModal').modal('show');
        }
        localStorage.setItem('#myModal','true');
    })

    $(document).ready(function(){
        $('#btn-pop').on('click',function(){
            $('#myModal').modal('hide');
        })
    })
</script>