<?php include('header.php');
if(isset($_SESSION['user_id']))
{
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
else
{
  echo '<script>window.location.href="login.php"</script>';
}



if(isset($_POST['save'])){

  $check1=$conn->prepare("select * from users where user_id=? and password=?");
  $check1->execute(array($_SESSION['user_id'],md5($_POST['pass1'])));
  $numE1=$check1->rowCount();
  
  
  if($numE1==0)
  {
    $errmsg="You have entered wrong old password";
  }

else
{
  if($_POST['pass2']!=$_POST['pass3']){
    $errmsg="Password Do Not Match";
  }
  else{
 
  $update=$conn->prepare("update users set password=? where user_id=?");
  $update->execute(array(md5($_POST['pass2']),$_SESSION['user_id']));
  if($update)
  {
    echo '<script>window.location.href="change-password.php?sucmsg=Your new password has been saved successfully!"</script>';
  }
}
}
}

 ?>
<style>
  
   .text-gold{color: #fff;}
   .btn-secondary{background: #1E1D32;border: 1px solid #1E1D32;color: #fff;padding: 8px 30px;border-radius: 18px;}
   .btn-secondary:hover{color: #fff;}
</style>
<?php include('user-cover.php');?>
<?php include 'user-profile-details.php'; ?>

<div class="games-area bg-color area-padding" >
	<div class="container">
		<div class="row">
			
				<?php include('user-sidebar.php');?>
			
			<div class="col-lg-9 col-md-9 col-sm-12 col-xs-12 main-d" >
				<div class="row">
				
				

					<?php if(isset($errmsg))
				{
					?>
		<p style="color:red; font-weight:bold;" align="center">* <?php echo $errmsg;?></p>
				<?php
			}
					 if(isset($msg1))
				{
					?>
		<p style="color:red; font-weight:bold" align="center"><i class="fa fa-times"></i> 
			<?php echo $msg1;?>
		</p>
				<?php
                }

				if(isset($_GET['sucmsg']))
				{
					?>
		<p style="color:#00C700; font-weight:bold" align="center"><i class="fa fa-check"></i>
			<?php echo $_GET['sucmsg'];?>
		</p>
					<?php
				}
               ?>
<div class="col-md-12">
      <h3 style="border-bottom:1px solid #d5057f; margin-top:0px;color:#d5057f">Change Password</h3>
    </div>
  </div>
    <div class="">
	<form action="" method="post" onsubmit="return checkvalidityC()">
      <div class="row">
        <div class="col-md-12">
    <div class="form-group">
    <label for="exampleInputEmail1" class="text-gold">Old Password</label>
    <input type="password" name="pass1" class="form-control" id="pass1">
    </div>
    <div class="form-group">
    <label for="exampleInputEmail1" class="text-gold">New Password</label>
    <input type="password" name="pass2" class="form-control" id="pass2">
    </div>
    <div class="form-group">
    <label for="exampleInputEmail1" class="text-gold">Confirm Password</label>
    <input type="password" name="pass3" class="form-control" id="pass3">
    </div>
  </div>
    
     
    <div class="col-md-12">
    <button type="submit" name="save" class="g-control-btn">Save </button>
  </div>
  <div class="col-md-12">
    <p style="color:red" id="errmsg"></p>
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
</div>

<script>

function checkvalidityC()
{
  var pass1=$('#pass1').val();
  var pass2=$('#pass2').val();
  var pass3=$('#pass3').val();
var regularExpression = /^(?=.*[0-9])(?=.*[!@#$%^&*])[a-zA-Z0-9!@#$%^&*]{8,20}$/;
 
  if(pass1.trim()=='')
  {
    $('#errmsg').html('* Please enter old password');
    return false;
  }
  
  else if(pass2.trim()=='')
  {
    $('#errmsg').html("* Please enter new password");
    return false;
  }
  else if(!regularExpression.test(pass2)){
		$('#errmsg').html('* Password should have lenght of 8 characters, atleast one number and one special character.');
		return false;
	}
  else if(pass3.trim()=='')
{
  
    $('#errmsg').html("* Please enter confirm password");
    return false;
}
  
  else if(pass2!=pass3)
  {
    
    $('#errmsg').html("* Passwords do not match");
    return false;
  }
  
  else{
     $('#errmsg').html("");
    return true;
  }
  
  
  
}


</script>




<?php include('footer.php'); ?>