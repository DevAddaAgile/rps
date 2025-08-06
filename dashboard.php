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
	
	$total_income = $conn->prepare("SELECT sum(price) AS totalIncome FROM orders WHERE added_by=?");
	$total_income->execute(array($rowS['user_id']));
	$total_income = $total_income->fetch();

	$percent = number_format($total_income['totalIncome'])*90/100;

	$revenue_today = $conn->query("SELECT sum(price) AS totalToday FROM orders WHERE DATE(date) = CURDATE() AND added_by='".$rowS['user_id']."' ");
	$revenue_today = $revenue_today->fetch();

	$today = number_format($revenue_today['totalToday'])*90/100;

	$revenue_week = $conn->query("SELECT  sum(price) AS totalWeek FROM orders WHERE  YEARWEEK(date, 1) = YEARWEEK(CURDATE(), 1) AND added_by='".$rowS['user_id']."' ");
	$revenue_week = $revenue_week->fetch();

	$week = number_format($revenue_week['totalWeek'])*90/100;

	$revenue_month = $conn->query("SELECT sum(price) AS totalMonth FROM orders WHERE MONTH(FROM_UNIXTIME(date)) = MONTH(CURDATE()) AND added_by='".$rowS['user_id']."' ");
	$revenue_month = $revenue_month->fetch();



 	}
 	else{
 		echo '<script>window.location.href="index.php"</script>';

 	}

?>

<style>
	h4{margin-bottom: .5rem;}
	.part{padding: 10px 20px; background: #171627;border-radius: 8px;}
	small{color: #fff;}
	.mt-b{margin-bottom: 15px}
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
						<h3 style=" margin-top:0px;color:#d5057f">Dashboard</h3>
						<p style="border-bottom:1px solid #d5057f;font-size:18px">Statistics and balance of your account</p>
					</div>
				</div>
				<div class="row">
					<div class="col-md-4">
						<div class="mt-b">
						<div class="part">
							<h4><img src="img/save-money.png" /> $<?= $percent;?></h4>
							<small>Earnings Net</small>
						</div>
						</div>
					</div>
					<div class="col-md-4">
						<div class="mt-b">
						<div class="part">
							<h4><img src="img/wallet.png" /> $<?= number_format($wallet['wallet_balance']);?></h4>
							<small>Balance</small>
						</div>
						</div>
					</div>
					<div class="col-md-4">
						<div class="mt-b">
						<div class="part">
							<h4><img src="img/man.png" /> <?= $count_subscribers;?></h4>
							<small>Subscriptions active</small>
						</div>
						</div>
					</div>
					<div class="col-md-4">
						<div class="mt-b">
						<div class="part">
							<p>$<?= $today;?></p>
							<small>Revenue today</small>
						</div>
						</div>
					</div>
					<div class="col-md-4">
						<div class="mt-b">
						<div class="part">
							<p>$<?= $week;?></p>
							<small>Revenue this week</small>
						</div>
						</div>
					</div>
					<div class="col-md-4">
						<div class="mt-b">
						<div class="part">
							<p>$<?= $revenue_month['totalMonth'];?></p>
							<small>Revenue this month</small>
						</div>
						</div>
					</div>

				</div>
				<div>
				<h3 style="border-bottom:1px solid #d5057f;margin-top:10px;color:#d5057f">Earning for this month(<?= date('M');?>)</h3>
				<div>
				<canvas id="canvas" height="450" width="600"></canvas>
				</div>
				</div>
			</div>
			</div>
			</div>
		</div>
	</div>
	 <?php // for each day in the month
	     
		for($i = 1; $i <=  date('t'); $i++)
		{
  		 // add the date to the dates array
   		$dates[] = '"'.date('Y') . "-" . date('m') . "-" . str_pad($i, 2, '0', STR_PAD_LEFT).'"';
   		$dates1[] = date('Y') . "-" . date('m') . "-" . str_pad($i, 2, '0', STR_PAD_LEFT);

		}

		$arr = array();
		foreach($dates1 as $d){
			$q = $conn->query("SELECT SUM(price) AS grandTotal FROM orders WHERE DATE(date) = '".$d."' AND added_by='".$rowS['user_id']."' ");
   			$q = $q->fetch();
   			if($q['grandTotal']!=''){
   			$t = $q['grandTotal'];
   		}
   		else{
   			$t = 0;
   		}
   		array_push($arr, $t);
		}

		?>
<?php require_once('footer.php');?>

	<script>
		
		var lineChartData = {

			labels : [<?= implode(',', $dates);?>],
			datasets : [
				
				{
					label: "My Second dataset",
					fillColor : "rgba(151,187,205,0.2)",
					strokeColor : "#d5057f",
					pointColor : "#d5057f",
					pointStrokeColor : "#fff",
					pointHighlightFill : "#fff",
					pointHighlightStroke : "rgba(151,187,205,1)",
					data : [<?= implode(',', $arr);?>]
				}
			]

		}

	window.onload = function(){
		var ctx = document.getElementById("canvas").getContext("2d");
		window.myLine = new Chart(ctx).Line(lineChartData, {
			responsive: true
		});
	}


	</script>

