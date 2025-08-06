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

	$total_subscriptions = $conn->prepare("SELECT * FROM subscribers WHERE subscribed_by=?");
	$total_subscriptions->execute(array($rowS['user_id']));
	$total_subscriptions = $total_subscriptions->rowCount();
	
 }
 	else{
 		echo '<script>window.location.href="index.php"</script>';

 	}

?>

<style>
	.verify p{background: #00a65a;color: #fff; padding: 8px 0; border-radius: 5px;}
</style>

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
						<h3 style=" margin-top:0px;color:#d5057f">Verify Account</h3>
						<p style="border-bottom:1px solid #d5057f;font-size:18px">Verified account!</p>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="verify">
								<p class="text-center">Your account is verified!</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php require_once 'footer.php';?>