<?php include('header.php');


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

	$count = $conn->prepare("SELECT * FROM subscribers WHERE subscribed_to=?");
	$count->execute(array($rowS['user_id']));
	$count = $count->rowCount();

	if(isset($_SESSION['user_id'])){

	$chk = $conn->prepare("SELECT * FROM subscribers WHERE subscribed_by=? AND subscribed_to=?");
	$chk->execute(array($_SESSION['user_id'],$rowS['user_id']));
	$chk = $chk->rowcount();
}

	if(isset($_POST['subscribe'])){
			$subscribe = $conn->prepare("INSERT INTO subscribers SET subscribed_by=?,subscribed_to=?,_date=?");
			$subscribe->execute(array($_SESSION['user_id'],$rowS['user_id'],date('Y-m-d H:i:s')));
			print('<script>window.location.href="user-profile.php?username='.$_GET['username'].'"</script>');
	}
	if(isset($_POST['unsubscribe'])){
		$unsubscribe = $conn->prepare("DELETE FROM subscribers WHERE subscribed_by=? AND subscribed_to=?");
		$unsubscribe->execute(array($_SESSION['user_id'],$rowS['user_id']));
		print('<script>window.location.href="user-profile.php?username='.$_GET['username'].'"</script>');
	}
 

?>

  <style>
  .profile-details{padding: 80px 0 0 0; background: #12111e; border-bottom: 3px solid #d5057f;}
.profilediv p,.profilediv a{color: #fff !important;}
a:hover{color: #fff}

.profile-photo input{position:absolute; top: -38px;left: 497px; z-index: 1; opacity: 0; cursor: pointer;}
.profile-photo p{position: absolute; top: -38px;left: 577px;background:rgba(0, 0, 0, 0.3);}
@media(max-width: 767px){
	.linkdiv a{display: block;text-align: center;}
}

</style>

<?php include('user-cover-profile.php');?>
        <!-- END Header -->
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
              <?php if($rowS['hide_last_seen']==0){ ?>
              <p class="lastlogin">Last Login: <?= date('h:i A d M Y',strtotime($rowS['lastlogin']));?></p>
            <?php } ?>
             
            	<p>Games <span style="background:#d5057f; padding: 3px;border-radius: 100%;width: 25px;height: 25px;display: inline-block;
    line-height: 20px;"><?= $user_game;?></p>
            
            </div>
</div>
</div>
</div>
</div>

<!--Team Start-->
<div class="games-area bg-color area-padding">
	<div class="container">
		<div class="row">
			
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				 
				<div class="main-d">
				<div class="row">		
			<div class="col-sm-12">
			<h3 style="border-bottom:1px solid #d5057f; margin-top:0px;color:#d5057f">Games</h3>
		</div>
	</div>
		<div class="row">
			<div class="all-games">
                        <!-- single-games end-->
                        <?php if($num>0){ foreach($all_games as $all){ ?>
                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <div class="single-games">
                            	
                                
                                <a href="game-details.php?gd=<?php print($all['game_id']);?>"><div class="games-img">
                                    <img src="upload/feature/<?= $all['game_feature_img'];?>" alt="">
                                </div>
                               
                            </div>
                            <h4 class="text-center myh4"  style="background:#d5057f; font-size: 16px"><?php print($all['game_title']);?></h4></a>
                        </div>
                    <?php } } else{ ?>
                        <p align="center" style="color:red;">No Games Found</p>
                    <?php } ?>
                </div>
			
				
						</div>
					</div>
					</div>
				</div>
			
		</div>
	</div>
</div>
<!--Team end-->





<?php include('footer.php');?>