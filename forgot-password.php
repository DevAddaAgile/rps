<?php require 'script.php';

$char="1234567890ABCDEFGHIJKLMNOPQRSTUVWXYZ";
$pass=substr(str_shuffle($char),0,8);

if(isset($_POST['regis'])){

	$email=$_POST['email'];
	//$usertype=$_POST['usertype'];
	$pattern="/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,})$/i";

	
$result =$conn->prepare("select * from users where email=? ");
$result->execute(array($email));
$num=$result->rowCount();


     if($num==0)
     {
     $errmsg="User does not exists";
     }
	 elseif($email==''){
	 	$errmsg="please enter your email ID";
	 }
	 
	 elseif(!preg_match($pattern, $email)){
	 	$errmsg="Please enter valid email";
	 }
	
	else{


	 $to2=$email;
  $subject2='[RPS] Forgot Password';
  $message2='<div style="border:5px solid #000 ;">
    <center>
    <div style="padding:20px; background:#fff">
    <img src="http://highflyerweb.in/projects/childsuccessgame/images/logo_login.jpg">
    </div>
    </center>
                        <div style=" padding:20px 30px; box-shadow:0 0 5px #000">
                        
                        <p>Hello </p>
                        <p>Welcome to RPS. Your new password has been sent to your registered email id. Please check</p>
                        <p></p>
                        <h3>New Password</h3>
                        <p><strong>Password:</strong> '.$pass.'</p>
                        

                        <a href="http://highflyerweb.in/projects/childsuccessgame/ebook-login.php">Login</a>
                     
                        
                        
                        
                        
        <p>&nbsp;</p><p>Thanking You</p>
                        <p>RPS</p>
                        </div></div>';
         
                
                $headers2 = "MIME-Version: 1.0" . "\r\n";
        $headers2 .= "Content-type:text/html;charset=UTF-8" . "\r\n";

        // More headers
        $headers2 .= "From:Artkia <contact@artkia.in>\r\n";

        mail($to2,$subject2,$message2,$headers2);

		$update=$conn->prepare("UPDATE users SET password=?,added_on=added_on where email=? ");
		$update->execute(array(md5($pass),$email));


		if($update)
        {
        echo '<script>window.location.href="forgot-password.php?sucmsg=Your new password has been sent to your email id. Please check and login."</script>';
        }
       else
        {
       $msg1="password not changed";
       }

 
	}
}


 ?>
<!doctype html>
<html class="no-js" lang="en">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="x-ua-compatible" content="ie=edge">
		<title>Signup - Playdo</title>
		<meta name="description" content="">
		<meta name="viewport" content="width=device-width, initial-scale=1">

		<!-- favicon -->		
		<link rel="shortcut icon" type="image/x-icon" href="img/logo/favicon.ico">

		<!-- all css here -->

		<!-- bootstrap v3.3.6 css -->
		<link rel="stylesheet" href="css/bootstrap.min.css">
		<!-- font-awesome css -->
		<link rel="stylesheet" href="css/font-awesome.min.css">
		<!-- style css -->
		<link rel="stylesheet" href="css/style.css">
		<!-- responsive css -->
		<link rel="stylesheet" href="css/responsive.css">

		<!-- modernizr css -->
		<script src="js/vendor/modernizr-2.8.3.min.js"></script>
	</head>
		<body data-spy="scroll" data-target="#navbar-example">

		<!--[if lt IE 8]>
			<p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
		<![endif]-->
 		<!-- Start Slider Area -->
        <div class="login-area area-padding fix">
            <div class="login-overlay"></div>
            <div class="table">
                <div class="table-cell">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-offset-3 col-md-6 col-sm-offset-3 col-sm-6 col-xs-12">
                                <div class="login-form">
                                    <h4 class="login-title text-center">Forgot Password</h4>
                                    	<?php 
							if(isset($_GET['sucmsg'])){ ?>
										<p style="color:#008000; font-weight:bold" align="center"><i class="fa fa-check"></i> 
											<?php echo $_GET['sucmsg'];?>
										</p>
									<?php
										}
										?>
                                    <div class="row">
                                        <form id="contactForm" method="POST" onsubmit="return checkform()" class="log-form">
                                            <div class="col-md-12 col-sm-12 col-xs-12">
                                                <input type="email" id="emailF" name="email" class="form-control" placeholder="Email" required >
                                            </div>
                                            <div class="col-md-12 col-sm-12 col-xs-12 text-center">
                                                <div class="check-group flexbox">
                                                    <a class="text-muted" href="login.php">Have an account? Login here</a>
                                                </div>
                                            </div>
                                            <div class="col-md-12 col-sm-12 col-xs-12 text-center">
                                                <button type="submit" name="regis" id="submit" class="slide-btn login-btn">Send</button>
                                                <div id="msgSubmit" class="h3 text-center hidden"></div> 
                                                <p id="errmsg" style="color:red; margin-top:10px" align="center"></p>
                                                <?php if(isset($errmsg))
				{
					?>
		<p style="color:#e74c3c; font-weight:bold; margin-top:10px" align="center">* <?php echo $errmsg;?></p>
				<?php
			}
					 if(isset($msg1))
				{
					?>
		<p style="color:#e74c3c; font-weight:bold;margin-top:10px" align="center"><i class="fa fa-times"></i> 
			<?php echo $msg1;?>
		</p>
				<?php
                }
               ?>
                                                <div class="clearfix"></div>
                                            </div>
                                            <div class="col-md-12 col-sm-12 col-xs-12 text-center">
                                                <div class="clear"></div>
                                                <!--<div class="separetor text-center"><span>Or with Sign</span></div>-->
                                                <div class="sign-icon">
                                                    <!--<ul>
                                                        <li><a class="facebook" href="#">Facebook</a></li>
                                                        <li><a class="twitter" href="#">twitter</a></li>
                                                        <li><a class="google" href="#">google+</a></li>
                                                    </ul>-->
                                                    <div class="acc-not">Don't have an account  <a href="signup.php">Sign up</a></div>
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
        <!-- End Slider Area -->
        <!-- jquery latest version -->
		<script src="js/vendor/jquery-1.12.4.min.js"></script>
		<!-- bootstrap js -->
		<script src="js/bootstrap.min.js"></script>
		<script type="text/javascript">
			function checkform() {
		var email=$('#emailF').val();
	
		
		var filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

		if(email==''){
			$('#errmsg').html("* Please enter your email");
			return false;
		}
		else if(!filter.test(email))
        {
  		 	$('#errmsg').html("* Please enter valid email");
		    return false;
        }
		
		
		else{
			return true;
		}
	}
</script>