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

	if(isset($_POST['save'])){
		if(isset($_POST['active_status'])){
			$active = 1;
		}
		else{
			$active = 0;
		}
		if(isset($_POST['hide_profile'])){
			$profile = 1;
		}
		else{
			$profile = 0;
		}
		if(isset($_POST['last_seen'])){
			$last_seen = 1;
		}
		else{
			$last_seen = 0;
		}
		if(isset($_POST['hide_subscribers'])){
			$subscribers = 1;
		}
		else{
			$subscribers = 0;
		}
		if(isset($_POST['hide_country'])){
			$country = 1;
		}
		else{
			$country = 0;
		}
		if(isset($_POST['hide_dob'])){
			$dob = 1;
		}
		else{
			$dob = 0;
		}

		$update_privacy = $conn->prepare("UPDATE users SET status=?,hide_subscribers=?,hide_country=?,hide_dob=?,hide_profile=?,hide_last_seen=? WHERE user_id=?");
		$update_privacy->execute(array($active,$subscribers,$country,$dob,$profile,$last_seen,$_SESSION['user_id']));
		echo '<script>window.location.href="privacy.php"</script>';
	}
 }
 	else{
 		echo '<script>window.location.href="index.php"</script>';

 	}

?>
<style>
	.part{background: #171627; padding: 10px 20px; border-radius: 8px; margin-bottom: 10px;}
	.panel{background: none !important;}
	.part small,.part p{color: #fff;}
	.checkbox label{color: #fff;}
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
						<h3 style=" margin-top:0px;color:#d5057f">Privacy and Security</h3>
						<p style="border-bottom:1px solid #d5057f;font-size:18px">Set your privacy</p>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							 
                    					<div class="panel panel-default">
                        					<div class="panel-body">
                        						<form method="post">
                            						<div class="form-group">
                                						<div class="checkbox checbox-switch switch-primary">
                                    						<label>
                                        					<input type="checkbox" name="active_status" <?php if($rowS['status']==1){ ?> checked <?php } ?>  />
                                        					<span></span>
                                        					Active Status (Online)
                                    						</label>
                                						</div>
                            						</div>

                            						<div class="form-group">
                                						<div class="checkbox checbox-switch switch-primary">
                                    						<label>
                                        					<input type="checkbox" name="hide_profile" <?php if($rowS['hide_profile']==1){ ?> checked <?php } ?> />
                                        					<span></span>
                                        					Hide profile (Search, page explore, explore creators)
                                    						</label>
                                						</div>
                            						</div>
                            						<div class="form-group">
                                						<div class="checkbox checbox-switch switch-primary">
                                    						<label>
                                        					<input type="checkbox" name="last_seen" <?php if($rowS['hide_last_seen']==1){ ?> checked <?php } ?> />
                                        					<span></span>
                                        					Hide last seen
                                    						</label>
                                						</div>
                            						</div>
                            						<div class="form-group">
                                						<div class="checkbox checbox-switch switch-primary">
                                    						<label>
                                        					<input type="checkbox" name="hide_subscribers" <?php if($rowS['hide_subscribers']==1){ ?> checked <?php } ?>/>
                                        					<span></span>
                                        					Hide number of subscribers
                                    						</label>
                                						</div>
                            						</div>
                            						<div class="form-group">
                                						<div class="checkbox checbox-switch switch-primary">
                                    						<label>
                                        					<input type="checkbox" name="hide_country" <?php if($rowS['hide_country']==1){ ?>checked <?php } ?>/>
                                        					<span></span>
                                        					Hide my country
                                    						</label>
                                						</div>
                            						</div>
                            						<div class="form-group">
                                						<div class="checkbox checbox-switch switch-primary">
                                    						<label>
                                        					<input type="checkbox" name="hide_dob" <?php if($rowS['hide_dob']==1){ ?>checked <?php } ?>/>
                                        					<span></span>
                                        					Show my birthdate
                                    						</label>
                                						</div>
                            						</div>
                            						<button type="submit" class="g-control-btn" name="save">Save changes</button>
                            						</form>
                        					</div>
                    					</div>

						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>


<?php require_once 'footer.php';?>