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
if(isset($_POST['save'])){

 if($_POST['country']==''){
  $errmsg="Please Enter Country";
 }
 elseif($_POST['city']==''){
  $errmsg="Please Enter City";
 }
 elseif($_POST['state']==''){
  $errmsg="Please Enter State";
 }
 elseif($_POST['zip']==''){
  $errmsg="Please Enter Zipcode";
 }
 elseif($_POST['address']==''){
  $errmsg="Please Enter Address";
 }
else{
  $update=$conn->prepare("update users set name=?,mobile=?,country=?,state=?,city=?,pin_code=?,present_add=? where user_id=?");
  $update->execute(array($_POST['fname'],$_POST['phone'],$_POST['country'],$_POST['state'],$_POST['city'],$_POST['zip'],$_POST['address'],$_SESSION['user_id']));


  if($update)
  {
    echo '<script>window.location.href="edit-profile.php?sucmsg=Your informations have been saved successfully!"</script>';
  }
}
}
?>
<style >
  
  .text-gold{color: #fff}
  .btn-secondary{background: #1E1D32;border: 1px solid #1E1D32;color: #fff;padding: 8px 30px;border-radius: 18px;}
   .btn-secondary:hover{color: #fff;}
   input[type="text"],input[type="email"]{
    color: #1E1D32;
   }
   .form-control::placeholder{color: #1E1D32;}
</style>
<?php include('user-cover.php');?>
        <!-- END Header -->
 <?php include 'user-profile-details.php'; ?>       
<!--Team Start-->
<div class="games-area bg-color area-padding">
	<div class="container">
		<div class="row">
			
				<?php include('user-sidebar.php');?>
			
			<div class="col-lg-9 col-md-9 col-sm-12 col-xs-12" >
				<div class="row">
					<div class="col-md-12">
						<div class="main-d">

					<?php if(isset($errmsg))
				{
					?>
		<p style="color:#e74c3c; font-weight:bold;" align="center">* <?php echo $errmsg;?></p>
				<?php
			}
					 if(isset($msg1))
				{
					?>
		<p style="color:#e74c3c; font-weight:bold" align="center"><i class="fa fa-times"></i> 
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

	<form action="" method="post" onsubmit="return checkvalidityC()" enctype="multipart/form-data">
      <div class="row">
      <div class="col-md-12">
      <h3 style="border-bottom:1px solid #d5057f; margin-top:0px;color:#d5057f;">Edit Profile</h3>
      </div>
        <div class="col-md-12">
    <div class="form-group">
    <label for="exampleInputEmail1" class="text-gold">Name</label>
    <input type="text" name="fname" class="form-control" id="fnameC" value="<?php echo $rowS['name']; ?>" placeholder="Name">
    </div>
  </div>
    
     
      <div class="col-md-6">
     <div class="form-group">
    <label for="exampleInputEmail1" class="text-gold">Email</label>
    <input type="email" class="form-control" id="emailC" readonly="readonly" value="<?php echo $rowS['email']; ?>" placeholder="Email">
     </div>
   </div>
     <div class="col-md-6">
     <div class="form-group">
    <label for="exampleInputEmail1" class="text-gold">Phone</label>
    <input type="text" name="phone" class="form-control" id="phoneC" value="<?php echo $rowS['mobile']; ?>" placeholder="Phone" onkeypress='return isNumberKey(event)'>
     </div>
   </div>
   <div class="col-md-6">
     <div class="form-group">
    <label for="exampleInputEmail1" class="text-gold">Country</label>
    <input type="text" name="country" class="form-control" id="countryC" 
    value="<?php echo $rowS['country']; ?>" placeholder="Country">
     </div>
   </div>
   <div class="col-md-6">
      <div class="form-group">
    <label for="exampleInputEmail1" class="text-gold">State</label>
    <input type="text" name="state" class="form-control" id="stateC" 
    value="<?php echo $rowS['state']; ?>" placeholder="State">
     </div>
   </div>
     <div class="col-md-6">
     <div class="form-group">
    <label for="exampleInputEmail1" class="text-gold">City</label>
    <input type="text" name="city" class="form-control" id="cityC" 
    value="<?php echo $rowS['city']; ?>" placeholder="City">
     </div>
   </div>
     <div class="col-md-6">
     <div class="form-group">
    <label for="exampleInputEmail1" class="text-gold">Zip</label>
    <input type="text" name="zip" class="form-control" id="zipC" 
    value="<?php echo $rowS['pin_code']; ?>" placeholder="Zip">
     </div>
   </div>
     <div class="col-md-6">
      <div class="form-group">
    <label for="exampleInputEmail1" class="text-gold">Address</label>
    <textarea name="address" class="form-control" id="addressC" style="height: 70px"><?php echo $rowS['present_add']; ?></textarea>
     </div>
   </div>
   <div class="col-md-6"></div>
    <div class="col-md-12">
    <button type="submit" name="save" class="g-control-btn">Save </button>
  </div>
  <div class="col-md-12">
    <p style="color:red" id="errmsg"></p>
  </div>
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





<?php
include('footer.php');

?>

<!--WeDo End-->

<script>

function checkvalidityC()
{

  var fname=$('#fnameC').val();
  var email=$('#emailC').val();
  var phone=$('#phoneC').val();

  
  var filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
  if(fname.trim()=='')
  {
    $('#errmsg').html('* Please enter your name');
    return false;
  }
  
  else if(email=='')
  {
    $('#errmsg').html("* Please enter email");
    return false;
  }
  else if(!filter.test(email))
{
  
    $('#errmsg').html("* Please enter valid address");
    return false;
}
  
  else if(phone=='')
  {
    
    $('#errmsg').html("* Please enter phone number");
    return false;
  }
  
  else{
    //return true;
  }
  
  
  
}
</script>