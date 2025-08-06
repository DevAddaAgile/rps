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

	$bank = $conn->prepare("select * from banking_details where userid=?");
	$bank->execute(array($_SESSION['user_id']));
	$chk_num = $bank->rowcount();
	$banking_details = $bank->fetch();

	if(isset($_POST['submit'])){
		if($chk_num>0){
			$update = $conn->prepare("update banking_details set holder_name=?,branch_name=?,account_number=?,Ifsc_code=? where userid=?");
			$update->execute(array($_POST['holder_name'],$_POST['branch_name'],$_POST['account_number'],$_POST['ifsc_code'],$_SESSION['user_id']));

			print('<script>window.location.href="withdrawal-method.php?sucmsg=Bank details updated successfully"</script>');
		}
		else{
			$insert = $conn->prepare("insert into banking_details set holder_name=?,branch_name=?,account_number=?,Ifsc_code=?,userid=?");
			$insert->execute(array($_POST['holder_name'],$_POST['branch_name'],$_POST['account_number'],$_POST['ifsc_code'],$_SESSION['user_id']));

			print('<script>window.location.href="withdrawal-method.php?sucmsg=Bank details added successfully"</script>');
		}
	}

	if(isset($_POST['paypal_submit'])){
		$update = $conn->prepare("UPDATE users SET paypal_email=? WHERE user_id=?");
		$update->execute([$_POST['paypal_email'],$rowS['user_id']]);
		print('<script>window.location.href="withdrawal-method.php?sucmsg=Email added successfully"</script>');
	}
	if(isset($_POST['payoneer_submit'])){
		$update = $conn->prepare("UPDATE users SET payoneer_email=? WHERE user_id=?");
		$update->execute([$_POST['payoneer_email'],$rowS['user_id']]);
		print('<script>window.location.href="withdrawal-method.php?sucmsg=Email added successfully"</script>');
	}
	if(isset($_POST['zelle_submit'])){
		$update = $conn->prepare("UPDATE users SET zelle_email=? WHERE user_id=?");
		$update->execute([$_POST['zelle_email'],$rowS['user_id']]);
		print('<script>window.location.href="withdrawal-method.php?sucmsg=Email added successfully"</script>');
	}
}
else{
	print('<script>window.location.href="index.php"</script>');
}



?>
<style>

	input[type="text"]{
		color: #000;
	}
	input[type="email"]{
		color: #000 !important;
	}
	.mb10{margin-bottom: 10px;}
</style>
<?php include('user-cover.php');?>
<?php include 'user-profile-details.php'; ?>
        <!-- END Header -->
        <!--Team Start-->
    <div class="games-area bg-color area-padding">
		<div class="container">
			<div class="row">
				<?php include('user-sidebar.php');?>
				<div class="col-lg-9 col-md-9 col-sm-12 col-xs-12 main-d">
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
				<div class="panel-group" id="accordion">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne"><span class="glyphicon glyphicon-folder-close">
                            </span>Banking Methods</a>
                        </h4>
                    </div>
                    <div id="collapseOne" class="panel-collapse collapse in">
                        <div class="panel-body">
                           <form method="post" onsubmit="return bankingDetails()">
						<div class="form-group">
							<label for="exampleInputEmail1" class="text-gold">Enter Account Holder Name</label>
						<input type="text" class="form-control" <?php if($chk_num>0){ ?> value="<?= $banking_details['holder_name'];?>" <?php } ?> id="holder_name" name="holder_name" required="required" />
						</div>
						<div class="form-group">
							<label for="exampleInputEmail1" class="text-gold">Enter Branch Name</label>
							<input type="text" class="form-control" <?php if($chk_num>0){ ?> value="<?= $banking_details['branch_name'];?>" <?php } ?> id="branch_name" name="branch_name" required />
						</div>
						<div class="form-group">
							<label for="exampleInputEmail1" class="text-gold">Enter Account Number</label>
							<input type="text" class="form-control" id="account_number" onkeypress="return isNumberKey(event)" <?php if($chk_num>0){ ?> value="<?= $banking_details['account_number'];?>"  <?php } ?> name="account_number" required />
						</div>
						<div class="form-group">
							<label for="exampleInputEmail1" class="text-gold">Enter IFSC Code</label>
							<input type="text" name="ifsc_code" <?php if($chk_num>0){ ?> value="<?= $banking_details['Ifsc_code'];?>" <?php } ?> id="ifsc_code" required class="form-control" />
						</div>
						<button type="submit" class="g-control-btn" name="submit">Add Details</button>
						<p style="color:red;margin-top:10px;" id="errmsg"></p>
						</form>
                        </div>
                    </div>
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo"><span class="glyphicon glyphicon-th">
                            </span>Paypal</a>
                        </h4>
                    </div>
                    <div id="collapseTwo" class="panel-collapse collapse">
                        <div class="panel-body">
                            <form method="post" onsubmit="return paypalDetails()">
                            	<div class="form-group">
                            		<label for="exampleInputEmail1" class="text-gold">Paypal Email</label>
                            		<input type="email" name="paypal_email" <?php if($rowS['paypal_email'] != ''){ ?> value="<?= $rowS['paypal_email'];?>" <?php } ?> id="paypal_email" placeholder="Email" required class="form-control mb10"/>
                            		<input type="email" name="cpaypal_email" id="cpaypal_email" placeholder="Confirm Email" class="form-control" required/>
                            		<button type="submit" class="g-control-btn" name="paypal_submit">Add Email</button>
                            		<p style="color:red;margin-top:10px;" id="errmsg1"></p>
                            	</div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseThree"><span class="glyphicon glyphicon-user">
                            </span>Payoneer</a>
                        </h4>
                    </div>
                    <div id="collapseThree" class="panel-collapse collapse">
                        <div class="panel-body">
                           <form method="post" onsubmit="return payoneerDetails()">
                            	<div class="form-group">
                            		<label for="exampleInputEmail1" class="text-gold">Payoneer Email</label>
                            		<input type="email" name="payoneer_email" <?php if($rowS['payoneer_email'] != ''){ ?> value="<?= $rowS['payoneer_email'];?>" <?php } ?> id="payoneer_email" placeholder="Email" required class="form-control mb10"/>
                            		<input type="email" class="form-control" id="cpayoneer_email" name="cpayoneer_email" placeholder="Confirm Email" required/>
                            		<button type="submit" class="g-control-btn" name="payoneer_submit">Add Email</button>
                            		<p style="color:red;margin-top:10px;" id="errmsg2"></p>
                            	</div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseFour"><span class="glyphicon glyphicon-file">
                            </span>Zelle</a>
                        </h4>
                    </div>
                    <div id="collapseFour" class="panel-collapse collapse">
                        <div class="panel-body">
                           <form method="post" onsubmit="return zelleDetails()">
                            	<div class="form-group">
                            		<label for="exampleInputEmail1" class="text-gold">Zelle Email</label>
                            		<input type="email" name="zelle_email" <?php if($rowS['zelle_email'] != ''){ ?> value="<?= $rowS['zelle_email'];?>" <?php } ?> id="zelle_email" placeholder="Email" required class="form-control mb10"/>
                            		<input type="email" name="czelle_email" id="czelle_email" placeholder="Confirm Email" class="form-control" required/>
                            		<button type="submit" class="g-control-btn" name="zelle_submit">Add Email</button>
                            		<p style="color:red;margin-top:10px;" id="errmsg3"></p>
                            	</div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
				</div>  
			</div>
		</div>
	</div>
	<!-- Team area End -->
<?php require_once 'footer.php'; ?>

<script>
		function isNumberKey(e) {
    var regex = new RegExp("^[0-9-]+$");
    var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);
    if (regex.test(str)) {
        return true;
    }

    e.preventDefault();
    return false;
}

	function bankingDetails(){
		if($('#holder_name').val()==''){
			$('#errmsg').html('* Please Enter Account Holder Name');
			$('#holder_name').focus();
			return false;
		}
		else if($('#branch_name').val()==''){
			$('#errmsg').html('* Please Enter Branch Name');
			$('#branch_name').focus();
			return false;
		}
		else if($('#account_number').val()==''){
			$('#errmsg').html('* Please Enter Account Number');
			$('#account_number').focus();
			return false;
		}
		else if($('#ifsc_code').val()==''){
			$('#errmsg').html('* Please Enter IFSC Code');
			$('#ifsc_code').focus();
			return false;
		}
		else{
			return true;
		}
	}

	function paypalDetails(){
		const filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

		let paypal_email = $('#paypal_email').val();
		let cpaypal_email = $('#cpaypal_email').val();

		if(paypal_email==''){
			$('#errmsg1').html('* Please Enter Email');
			$('#paypal_email').focus();
			return false;
		}
		else if(cpaypal_email==''){
			$('#errmsg1').html('* Please Enter Confirm Email');
			$('#cpaypal_email').focus();
			return false;
		}
		else if(!filter.test(paypal_email)){
			$('#errmsg1').html('* Please Enter a Valid Email');
			$('#paypal_email').focus();
			return false;
		}
		else if(!filter.test(cpaypal_email)){
			$('#errmsg1').html('* Please Enter a Valid Email');
			$('#cpaypal_email').focus();
			return false;
		}
		else if(paypal_email != cpaypal_email){
			$('#errmsg1').html('* Email do not match!');
			$('#paypal_email').focus();
			$('#cpaypal_email').focus();
			return false;
		}
		else{
			return true;
		}
	}

	function payoneerDetails(){
		const filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

		let payoneer_email = $('#payoneer_email').val();
		let cpayoneer_email = $('#cpayoneer_email').val();

		if(payoneer_email==''){
			$('#errmsg2').html('* Please Enter Email');
			$('#payoneer_email').focus();
			return false;
		}
		else if(cpayoneer_email==''){
			$('#errmsg2').html('* Please Enter Email');
			$('#cpayoneer_email').focus();
			return false;
		}
		else if(!filter.test(payoneer_email)){
			$('#errmsg2').html('* Please Enter a Valid Email');
			$('#payoneer_email').focus();
			return false;
		}
		else if(!filter.test(cpayoneer_email)){
			$('#errmsg2').html('* Please Enter a Valid Email');
			$('#cpayoneer_email').focus();
			return false;
		}
		else if(payoneer_email != cpayoneer_email){
			$('#errmsg2').html('* Email do not match!');
			$('#payoneer_email').focus();
			$('#cpayoneer_email').focus();
			return false;
		}
		else{
			return true;
		}
	}

	function zelleDetails(){
		const filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

		let zelle_email = $('#zelle_email').val();
		let czelle_email = $('#czelle_email').val();

		if(zelle_email==''){
			$('#errmsg3').html('* Please Enter Email');
			$('#zelle_email').focus();
			return false;
		}
		else if(czelle_email==''){
			$('#errmsg3').html('* Please Enter Email');
			$('#czelle_email').focus();
			return false;
		}
		else if(!filter.test(zelle_email)){
			$('#errmsg3').html('* Please Enter a Valid Email');
			$('#zelle_email').focus();
			return false;
		}
		else if(!filter.test(czelle_email)){
			$('#errmsg3').html('* Please Enter a Valid Email');
			$('#czelle_email').focus();
			return false;
		}
		else if(zelle_email != czelle_email){
			$('#errmsg3').html('* Email do not match!');
			$('#zelle_email').focus();
			$('#czelle_email').focus();
			return false;
		}
		else{
			return true;
		}
	}

</script>