<?php include 'header.php';
$sqlFol1=$conn->prepare("select * from users where username=? ");
    $sqlFol1->execute(array($_GET['username']));
    $rowS=$sqlFol1->fetch();

	$games=$conn->prepare("select * from game where userid=?");
	$games->execute(array($rowS['user_id']));
	$all_games=$games->fetchall();
    $num=$games->rowcount();

	
    $user_game = $conn->prepare("select * from game where userid=? ");
    $user_game->execute(array($rowS['user_id']));
    $user_game = $user_game->rowcount();




?>

 <style>
  .profile-details{padding: 80px 0 30px 0; background: #12111e; border-bottom: 3px solid #d5057f;}
.profilediv p,.profilediv a{color: #fff !important;}
a:hover{color: #fff}
.profilediv p span{background: #d5057f; padding: 10px; font-size: 20px;display: block; width: 207px; margin: 0 auto;}
.profile-photo input{position:absolute; top: -38px;left: 497px; z-index: 1; opacity: 0; cursor: pointer;}
.profile-photo p{position: absolute; top: -38px;left: 577px;background:rgba(0, 0, 0, 0.3);}
@media(max-width: 767px){
    .linkdiv a{display: block;text-align: center;}
}

</style>

<?php include('user-cover-profile.php');?>
<div class="profile-details">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 col-md-12" >
  <?php if($rowS['image']!=''){ ?>
            <div class="form-group">
            <img src="upload/user/<?= $rowS['image'];?>" style="height:150px;width:150px; margin-top: -150px;border:3px solid #d5057f" class="img-circle center-block">
            </div>
            <?php } else{ ?>
            <div class="form-group">
            <img src="img/avatar.png" style="height:150px;width:150px;margin-top: -150px; border:3px solid #d5057f" class="img-circle center-block">
            </div>
            <?php } ?>
            <div class="profilediv">
              <p><?= $rowS['name'];?></p>
              <p>@<?= $rowS['username'];?></p>
              <p><?= $rowS['country'];?></p>
              <p class="lastlogin">Last Login: <?= date('h:i A d M Y',strtotime($rowS['lastlogin']));?></p>
              <p><span><small class="btn-block "><?= $user_game;?></small><a href="#">Games</a></span></p>
            </div>
</div>
</div>
</div>
</div>
        <!-- END Header -->
         <!-- Start Games Area -->
        <div class="games-area bg-color area-padding">
            <div class="container">
            	<div class="row">
            		<div class="col-lg-3 col-md-3 "></div>
            	<div class="col-lg-9 col-md-9 col-sm-12 col-xs-12">
                    <div class="linkdiv">
                            <p><a href="user-profile.php?username=<?php echo $rowC['username'];?>">About <?php echo $rowC['name'];?></a> <br class="hidden-md hidden-sm"/> <a href="user-games.php?username=<?php echo $rowC['username'];?>"><?php echo $rowC['name'];?>'s Games</a></p>

                    </div>
                    <div class="main-d">
               <div class="row">
               	<?php
				if(isset($_GET['sucmsg']))
				{
					?>
		<p style="color:#00C700; font-weight:bold" align="center"><i class="fa fa-check"></i>
			<?php echo $_GET['sucmsg'];?>
		</p>
					<?php
				}
               ?>

					<div class="all-games">
                        <!-- single-games end-->
                        <?php if($num>0){ foreach($all_games as $all){ ?>
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="single-games">
                            	
                                
                                <a href="game-details.php?gd=<?php print($all['game_id']);?>"><div class="games-img">
                                    <img src="upload/feature/<?= $all['game_feature_img'];?>" alt="">
                                </div>
                               
                            </div>
                            <h4 class="text-center myh4"  style="background:#d5057f; font-size: 16px"><?php print($all['game_title']);?></h4></a>
                        </div>
                    <?php } } else{ ?>
                        <p align="center" style="color:red;">No Games yet</p>
                    <?php } ?>
                        <!-- single-games end-->
					</div>
                </div>
              </div>
            </div>
        </div>
        </div>
        </div>
        <!-- Games area End -->
<?php include 'footer.php';?>