<?php require_once 'header.php';

if(isset($_SESSION['user_id'])){
	$sqlFol1=$conn->prepare("select * from users where user_id=? ");
	$sqlFol1->execute(array($_SESSION['user_id']));
	$rowS=$sqlFol1->fetch();

	$user_game = $conn->prepare("select * from game where userid=? ");
	$user_game->execute(array($rowS['user_id']));
	$user_game = $user_game->rowcount();

	$count_subscribers = $conn->prepare("SELECT * FROM subscribers WHERE subscribed_to=?");
	$count_subscribers->execute(array($rowS['user_id']));
	$count_subscribers = $count_subscribers->rowCount();

	$subscribe = $conn->prepare("SELECT * FROM subscribers WHERE subscribed_by=? ORDER BY id ASC");
	$subscribe->execute(array($_SESSION['user_id']));
	$total_subscriptions = $subscribe->rowCount();
	$subscribe = $subscribe->fetchAll();
	
 }
 	else{
 		echo '<script>window.location.href="index.php"</script>';

 	}

?>

<?php include('user-cover.php');?>
        <!-- END Header -->
<?php include 'user-profile-details.php'; ?>
<div class="games-area bg-color area-padding">
	<div class="container">
		<div class="row">
			<?php include('user-sidebar.php');?>
			<div class="col-lg-9 col-md-9 col-sm-12 col-xs-12">
				<div class="main-d">
					<div class="row">
						<div class="col-lg-12 col-md-12">
						<h3 style=" margin-top:0px;color:#d5057f">My subscriptions</h3>
						<p style="border-bottom:1px solid #d5057f;font-size:18px">Users you have subscribed to your content</p>
						</div>
					</div>
					<div class="row">
						<?php
						if($total_subscriptions > 0){ 
						foreach($subscribe as $a){
							$info = $conn->prepare("SELECT * FROM users WHERE user_id=?");
							$info->execute(array($a['subscribed_to']));
							$info = $info->fetch();
							if($info['image']!=''){
								$img = 'upload/user/'.$info['image'];
							}
							else{
								$img = 'img/avatar.png';
							}
							?>
						<div class="col-md-3 col-sm-3 col-xs-6">
							<div class="single-user text-center">
								<a href="user-profile.php?username=<?= $info['username'];?>"><img src="<?= $img;?>"/></a>
								<h4><a href="user-profile.php?username=<?= $info['username'];?>"><?= $info['name'];?></a></h4>
							</div>
						</div>
						<?php } } else{ ?>
						<div class="col-md-12">
							<h3 class="img-con"><img src="img/verified-user1.png" class="center-block"/></h3>
							<p class="text-center">You have not subscribed to any user</p>
						</div>
						<?php } ?>	
					</div>
				</div>
			</div>
		</div>
	</div>
</div>


<?php require_once 'footer.php';?>