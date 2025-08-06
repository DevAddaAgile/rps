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
 		echo '<script>window.location.href="index.php"</script>';

 	}
 

 /*if(isset($_POST['pay_now']))
 {
 	if($_POST['amount']==''){
 		$errmsg="Please Add Money";
 	}
 	else{
 	$_SESSION['wallet']=$_POST['amount'];
 	echo '<script>window.location.href="https://sandbox.paypal.com/cgi-bin/webscr?cmd=_cart&upload=1&item_name_1=MyMysticMaster_Wallet&item_number_1=10&amount_1='.$_POST['amount'].'&quantity_1=1&currency_code=INR&business=ijazahmed00@gmail.com&no_note=0&return=https://mymysticmaster.com/wallet-success.php&cancel_return=https://mymysticmaster.com/wallet-cancel.php&notify_url=http://example.com/ipn.php"</script>';
 }
 }*/





?>
<style>
	.modal-title{color: #000;}
	.ast_btn{color: red; font-size: 18px;}
	.ast_btn:hover{color: red;}
	.input-money{border: 1px solid #ccc;border-radius: 4px;width: 70%;padding: 6px 14px;}
	input[type="text"]{color: #000;}
	input[type="password"]{color: #000;}
	.modal-header{border: none;}
	.modal-footer{border: none;}
	@media(max-width: 767px){
		.mt-20{margin-top: 20px;}
	}
</style>
<!-- Start Bottom Header -->
<?php include('user-cover.php');?>
<?php include 'user-profile-details.php'; ?>
<!--Team Start-->
<div class="games-area bg-color area-padding">
	<div class="container">
		<div class="row">
			
				<?php include('user-sidebar.php');?>
			
			<div class="col-lg-9 col-md-9 col-sm-12 col-xs-12">
				<div class="row">
					<div class="col-md-6 col-sm-12 col-xs-12">
					<div class="ast_shop_main">
						<div class="box1">
							<div class="" style="background: #26253f;text-align: center;padding:30px 30px;">
								<form method="get" action="stripe/index.php" onsubmit="return addMoney()">
               							<h3 style="color: #fff;">Add to Wallet</h3>
               							<input type="text" placeholder="Enter Amount $" name="add_to_wallet" id="add_to_wallet" onkeypress="return isNumberKey(event)" class="input-money">
               						<p style="margin: 30px 0">
               						<button type="submit" class="g-control-btn"> Add</button>
               					</p>
               					<p style="color:red;margin-top:10px;" id="errmsg"></p>
               				</form>
               						</div>
						</div>
					</div>
					</div>
					<div class="col-md-6 col-sm-12 col-xs-12">
					<div class="ast_shop_main mt-20">
						<div class="box1">
									<div id="hide_div" style="background:#26253f;text-align: center;padding:30px 30px;height:275px;">
										<button type="button" style="margin-top:85px;" id="btn-pop" class="g-control-btn">Show Balance</button>
									</div>
               						<div class="" id="show_balance" style="background: #26253f;text-align: center;padding:30px 30px;display:none ">
               							<h3 style="color: #fff;">Wallet Balance</h3>
               							<?php 
               							$show=$conn->prepare("select * from users where user_id=?");
               							$show->execute(array($_SESSION['user_id']));
               							$w=$show->rowCount();
               							$wallet=$show->fetch();
               							

               							if($w==1)
               							{
               							?>


               							<h2><i class="fa fa-dollar"></i> <?php echo number_format($wallet['wallet_balance']);?></h2>
               							<?php
               						}else
               						{
               							?>
               							<h2><i class="fa fa-dollar"></i> 0.00</h2>
               							<?php
               						}
               						?>
               						<p style="margin: 30px 0">
               						<a href="withdraw-request.php" class="g-control-btn"> Withdraw Request</a>
               					</p>
               						</div>
		</div>
			
			
				
						</div>
					</div>
					</div>
				</div>
			
		</div>
	</div>
</div>
<!--Team end-->

 <!-- Modal -->
  <div class="modal fade" id="myModal2" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Enter Password</h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
          	<input type="password" placeholder="Enter Password" id="input-pass" class="form-control" name="pass">
          </div>
          <div class="form-group">
          	<button type="button" class="btn btn-primary" id="btn-submit">Submit</button>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
      
    </div>
  </div>

<script>

	function addMoney(){
		var add_to_wallet=$('#add_to_wallet').val();

		if(add_to_wallet==''){
			$('#errmsg').html('* Please Enter Amount');
			$('#add_to_wallet').focus();
			return false;
		}
		else{
			return true;
		}
	}


	function isNumberKey(e){
    

    var regex = new RegExp("^[0-9-]+$");

    var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);

    if (regex.test(str)) {

        return true;

    }
    e.preventDefault();

    return false;
}




</script>

<?php
include('footer.php');

?>

<script>
	$(document).ready(function(){
		$('#btn-pop').on('click',function(){
			$('#myModal2').modal('show');
		})
	})

	$(document).ready(function(){
		$('#btn-submit').on('click',function(){
			var pass = $('#input-pass').val();
			$.ajax({
				url:'ajax-wallet-balance.php',
				type:'POST',
				data:'pass='+pass,
				success:function(data){
					if(data==1){
						$('#input-pass').val('');
						$('#myModal2').modal('hide');
						$('#hide_div').hide();
						$('#show_balance').show();
					}
					if(data==2){
						window.alert('Wrong Password');
						$('#input-pass').val('');
					}
				}
			})
		})
	})

</script>

