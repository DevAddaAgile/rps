<?php include 'header.php';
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
	print('<script>window.location.href="index.php"</script>');
}





if(isset($_POST['request'])){
	$wallet = $conn->prepare("select * from users where user_id=?");
	$wallet->execute(array($_SESSION['user_id']));
	$wallet = $wallet->fetch();

	if($wallet['wallet_balance']=='' || number_format($wallet['wallet_balance'])==0){
		echo '<script>alert("You have no balance in your wallet")</script>';
	}
	else{
		if($_POST['money_request'] <= $wallet['wallet_balance']){
			
			if(isset($_POST['Withdrawal_method'])){
				if($_POST['Withdrawal_method']==1){
					$method =1;
				}
				elseif($_POST['Withdrawal_method']==2){
					$method=2;
				}
				elseif($_POST['Withdrawal_method']==3){
					$method=3;
				}
				else{
					$method=4;
				}
			}

			$insert = $conn->prepare("insert into money_request set userid=?,request_amount=?,withdrawal_method=?,date=?");
			$insert->execute(array($_SESSION['user_id'],$_POST['money_request'],$method,date('Y-m-d H:i:s')));

			 $present_balance = number_format($wallet['wallet_balance'])-number_format($_POST['money_request']);

			 $update = $conn->prepare("update users set wallet_balance=? where user_id=?");
			 $update->execute(array($present_balance,$_SESSION['user_id']));

			 print('<script>window.location.href="wallet.php"</script>');
		}
		else{
			echo '<script>alert("Enter amount is larger than your wallet balance")</script>';
		}
	}
}


 ?>
 <style>
 	input[type="text"]{
 		color: #000;
 	}
 	.mt-15{margin-top: 15px;}
 	@media(max-width: 767px){
 		.btn-req{width: 234px;margin-bottom: 10px;}
 	}
 </style>
<!-- Start Bottom Header -->
    
<?php include('user-cover.php');?>
<?php include 'user-profile-details.php'; ?>
        <!-- END Header -->
<!--Team Start-->
	<div class="games-area bg-color area-padding">
		<div class="container">
			<div class="row">
				<?php include('user-sidebar.php');?>
				<div class="col-lg-9 col-md-9 col-sm-12 col-xs-12 main-d">
					<div>
						<form method="post" onsubmit="return moneyRequest()">
							<div class="form-group">
								<label for="exampleInputEmail1" class="text-gold">Enter Withdrawal Amount (<i class="fa fa-dollar"></i>)</label>
								<input type="text" name="money_request" placeholder="Enter Amount" class="form-control" id="money_request"  onkeypress="return isNumberKey(event)" required="required" />
								<label for="exampleInputEmail1" class="text-gold mt-15">Select Withdrawal Method</label>
								<p><input type="radio" name="Withdrawal_method" value="1" id="bank"> On Bank Account</p>
								<p><input type="radio" name="Withdrawal_method" value="2" id="paypal"> On Paypal</p>
								<p><input type="radio" name="Withdrawal_method" value="3" id="payoneer"> On Payoneer</p>
								<p><input type="radio" name="Withdrawal_method" value="4" id="zelle"> On Zelle</p>
							</div>
							<p><button type="submit" class="g-control-btn btn-req" name="request">Send Request</button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="Withdrawal-method.php" class="g-control-btn">Add Banking Details</a></p>
							<p style="color:red;margin-top:10px;" id="errmsg"></p>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- Team area End -->
<?php include 'footer.php'; ?>

<script>
	function moneyRequest(){
		if($('#money_request').val()==''){
			$('#errmsg').html("* Please Enter Amount");
			$('#money_request').focus();
			return false;
		}
		else if($('input[name="Withdrawal_method"]:checked').length==0){
			$('#errmsg').html("* Please Select Method Option");
			return false;
		}
		else{
			return true;
		}
		return false;
	}

	function isNumberKey(e) {
    var regex = new RegExp("^[0-9-]+$");
    var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);
    if (regex.test(str)) {
        return true;
    }

    e.preventDefault();
    return false;
}

</script>