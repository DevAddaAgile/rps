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

	$payments_made = $conn->prepare("SELECT * FROM orders WHERE user_id=?");
	$payments_made->execute(array($rowS['user_id']));
	$chk_payment = $payments_made->rowCount();
	$payments_made = $payments_made->fetchAll();
	
 }
 	else{
 		echo '<script>window.location.href="index.php"</script>';

 	}
?>

<style>
	.filter-result{background: #171627;padding: 10px;border-radius: 5px;}
	.filter-result select{background: none;border: none;}
	.filter-result select option{background: #171627;}
	tbody tr td{background: #26253f;}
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
						<h3 style=" margin-top:0px;color:#d5057f">Payments</h3>
						<p style="border-bottom:1px solid #d5057f;font-size:18px">History of all payments made</p>
						</div>
					</div>
					<?php if($_SESSION['usertype']==2){ ?>
					<div class="row">
						<div class="col-md-12">
							<p class="pull-right">Filter by
								<span class="filter-result">
									<select onchange="select_payment(this.value)">
										<option value="1">Payments made</option>
										<option value="2">Payments received</option>
									</select>
								</span> 
							</p>
						</div>
					</div>
					<?php } ?>
					<div class="row">
						<?php if($chk_payment > 0){ ?>
						<div class="col-md-12">
							<div class="table-responsive">
								<table class="table table-bordered table-striped" style="text-align:center">
									<thead>
										<tr>
											<td>Sl No</td>
											<td>Name</td>
											<td>Amount</td>
											<td>Date</td>
										</tr>
									</thead>
									<tbody>
									<?php $i=1; 
									foreach($payments_made as $made){
										$user = $conn->prepare("SELECT * FROM game WHERE game_id=?");
										$user->execute(array($made['product_id']));
										$user = $user->fetch();
										$user_info = $conn->prepare("SELECT * FROM users WHERE user_id=?");
										$user_info->execute(array($user['userid']));
										$user_info = $user_info->fetch();
										?>
										<tr>
											<td><?= $i;?></td>
											<td><?= $user_info['name'];?></td>
											<td><?= $user['game_price'];?></td>
											<td><?= date('d M,Y',strtotime($made['date']));?></td>
										</tr>
									<?php $i++; } ?>
									</tbody>
								</table>
							</div>
						</div>
						<?php } else{ ?>
							<div class="col-md-12">
							<h3 class="img-con"><img src="img/payment-method.png" class="center-block"/></h3>
							<p class="text-center">You haven't made any payments yet</p>
							</div>
						<?php } ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>


<?php require_once 'footer.php';?>

<script>
	function select_payment(str){
		if(str==2){
			window.location.href="payment-received.php";
		}
	}
</script>
