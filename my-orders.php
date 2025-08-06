<?php include 'header.php';
if(isset($_SESSION['user_id'])){
	$games=$conn->prepare("select * from orders where user_id=? and status=?");
	$games->execute(array($_SESSION['user_id'],1));
	$all_games=$games->fetchall();
    $num=$games->rowcount();

	$sqlFol1=$conn->prepare("select * from users where user_id=? ");
	$sqlFol1->execute(array($_SESSION['user_id']));
	$rowS=$sqlFol1->fetch();

    $user_game = $conn->prepare("select * from game where userid=? ");
    $user_game->execute(array($rowS['user_id']));
    $user_game = $user_game->rowcount();

    $count_subscribers = $conn->prepare("SELECT * FROM subscribers WHERE subscribed_to=?");
    $count_subscribers->execute(array($rowS['user_id']));
    $count_subscribers = $count_subscribers->rowCount();

    $total_subscriptions = $conn->prepare("SELECT * FROM subscribers WHERE subscribed_by=?");
    $total_subscriptions->execute(array($rowS['user_id']));
    $total_subscriptions = $total_subscriptions->rowCount();

}
else{
	print('<script>window.location.href="index.php"</script>');
}


?>
<?php include('user-cover.php');?>
<?php include 'user-profile-details.php'; ?>
        <!-- END Header -->
         <!-- Start Order Area -->
        <div class="games-area bg-color area-padding">
            <div class="container">
            	<div class="row">
            		<?php include('user-sidebar.php');?>
            	<div class="col-lg-9 col-md-9 col-sm-12 col-xs-12">
                    <div class="main-d">
                    <div class="row">
                        <div class="col-lg-12 col-md-12">
                        <h3 style=" margin-top:0px;color:#d5057f">My orders</h3>
                        <p style="border-bottom:1px solid #d5057f;font-size:18px"></p>
                        </div>
                    </div>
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
                        <?php if($num>0){ foreach($all_games as $all){ 

                            $g=$conn->prepare("select * from game where game_id=?");
                            $g->execute(array($all['product_id']));
                            $g=$g->fetch();
                            ?>
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="single-games">
                                 
                                <div class="games-img">
                                    <img src="upload/feature/<?= $g['game_feature_img'];?>" alt="">
                                </div>
                                <a class="games-btn" href="<?php if(isset($_SESSION['user_id'])){ ?> play-game.php?play=<?= $g['game_id'];?> <?php } else{ ?> login.php <?php } ?>" style="position: absolute; top:30%; left: 25%">Play Now</a>
                            </div>
                            <h4 class="text-center myh4"  style="background:#d5057f; font-size: 16px"><?php print($g['game_title']);?></h4> 
                        </div>
                    <?php } } else{ ?>
                        <div class="col-md-12">
                            <h3 class="img-con"><img src="img/receive.png" class="center-block"/></h3>
                            <p class="text-center">You do not give any orders</p>
                        </div>
                    <?php } ?>
                        <!-- single-games end-->
					</div>
                </div>
            </div>
              </div>
            </div>
        </div>
        </div>
        <!-- Order area End -->
<?php include 'footer.php';?>