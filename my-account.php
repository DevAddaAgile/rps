<?php include('header.php');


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
<?php include('user-cover.php');?>
        <!-- END Header -->
<?php include 'user-profile-details.php'; ?>       

<!--Team Start-->
<div class="games-area bg-color area-padding">
	<div class="container">
		<div class="row">
			
				<?php include('user-sidebar.php');?>
			
			<div class="col-lg-9 col-md-9 col-sm-12 col-xs-12">
				<div class="main-d">
				<div class="row">		
			<div class="col-sm-12">
			<h3 style="border-bottom:1px solid #d5057f; margin-top:0px;color:#d5057f">Personal Details</h3>
		</div>
	</div>
		<div class="row">
			<div class="col-sm-6" >
				<ul class="detailsul">
					<li ><strong><i class="fa fa-envelope"></i> Email</strong><span class="pull-right"><?php echo $rowS['email'];?></span></li>
					
					<li ><strong><i class="fa fa-map-marker"></i> Country</strong><span class="pull-right"><?php echo $rowS['country'];?></span></li>
					<li ><strong><i class="fa fa-map-marker"></i> Present Address</strong><span class="pull-right"><?php echo $rowS['present_add'];?></span></li>
					<li ><strong><i class="fa fa-birthday-cake"></i> Date of Birth</strong><span class="pull-right"><?php echo date('d M Y',strtotime($rowS['dob']));?></span></li>
					<li ><strong><i class="fa fa-calendar"></i> Joined On</strong><span class="pull-right"><?php echo date('d M Y',strtotime($rowS['added_on']));?></span></li>
					
										
				</ul>

			</div>
			<div class="col-sm-6" >
				<ul class="detailsul">
				<li><strong><i class="fa fa-phone"></i> Phone</strong><span class="pull-right"><?php echo $rowS['mobile'];?></span></li>
				<li><strong><i class="fa fa-map-marker"></i> State</strong><span class="pull-right"><?php echo $rowS['state'];?></span></li>
				<li><strong><i class="fa fa-map-marker"></i> City</strong><span class="pull-right"><?php echo $rowS['city'];?></span></li>
				<li><strong><i class="fa fa-map-marker"></i> Zipcode</strong><span class="pull-right"><?php echo $rowS['pin_code'];?></span></li>
				</ul>
			</div>
			<div class="col-sm-6"></div>
			
				
						</div>
					</div>
					</div>
				</div>
			
		</div>
	</div>
</div>
<!--Team end-->





<?php include('footer.php');?>