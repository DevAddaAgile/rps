<?php require 'script.php'; 


if(isset($_POST['register'])){

	$pattern = "/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,})$/i";
	
	$loginCheck=$conn->prepare("select * from users where email=?");
	$loginCheck->execute(array($_POST['email']));
	$num=$loginCheck->rowCount();

	$loginCheck1=$conn->prepare("select * from users where username=?");
	$loginCheck1->execute(array($_POST['uname']));
	$num1=$loginCheck1->rowCount();

	if(isset($_POST['chk'])){
		$chk="yes";
	}
	else{
		$chk='';
	}

	if(empty($_POST['name'])){
		$errmsg="* Please enter name";
	}
	elseif($_POST['email']==''){
		$errmsg="* Please enter email";
	}
	elseif(!preg_match($pattern, $_POST['email'])){
		$errmsg="* Please enter valid email";
	}
	elseif($_POST['dob']==''){
		$errmsg="* Please select your date of birth";
	}
	elseif($_POST['usertype']==''){
		$errmsg="* Please select usertype";
	}
	elseif($_POST['password']==''){
		$errmsg="* Please enter password";
	}
	elseif($_POST['cpass']==''){
		$errmsg="* Please enter confirm password";
	}
	elseif($_POST['password']!=$_POST['cpass']){
		$errmsg="* Passwords do not match";
	}
	elseif($chk==''){
		$errmsg="* Please check our terms & conditions";
	}
	elseif ($num1>0) {
		$errmsg="* Account already exists. Use another username.";
	}
	elseif ($num>0) {
		$errmsg="* Account already exists. Use another email.";
	}

	else{
		$insert=$conn->prepare("insert into users set name=?,username=?,email=?,password=?,usertype=?,status=?,dob=?");
		$insert->execute(array($_POST['name'],$_POST['uname'],$_POST['email'],md5($_POST['password']),$_POST['usertype'],0,$_POST['dob']));

		$lastID = $conn->lastInsertId();

		 $to2= $_POST['email'];
  		 $subject2='[RPS] REGISTRATION';
  		 $message2='<div style="border:5px solid #d5057f ;">
    <center>
    <div style="padding:20px; background:#fff">
    <img src="http://www.highflyerweb.in/projects/RPS/img/avatar.png">
    </div>
    </center>
                        <div style=" padding:20px 30px; box-shadow:0 0 5px #000">
                        
                        <p>Hello </p>
                        <p>'.$_POST['name'].'</p>
                        <p>Thank you for join with us</p>
                        <h3>Click on the below link to verify your email</h3>
                        <p><a href="http://www.highflyerweb.in/projects/RPS/activate.php?a='.$lastID.'">http://www.highflyerweb.in/projects/RPS/activate.php</a></p>
                    
                        
        <p>&nbsp;</p><p>Thanking You</p>
                        <p>RPS</p>
                        </div></div>';
         
                
                $headers2 = "MIME-Version: 1.0" . "\r\n";
        $headers2 .= "Content-type:text/html;charset=UTF-8" . "\r\n";

        // More headers
        $headers2 .= "From:RPS<contact@highflyerweb.in>\r\n";

        $mail=mail($to2,$subject2,$message2,$headers2);



		echo '<script>window.location.href="thankyou.php"</script>';
	}
}

?>

<!doctype html>
<html class="no-js" lang="en">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="x-ua-compatible" content="ie=edge">
		<title>Signup - RPS</title>
		<meta name="description" content="">
		<meta name="viewport" content="width=device-width, initial-scale=1">

		<!-- favicon -->		
		<link rel="shortcut icon" type="image/x-icon" href="img/icon.png">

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
        <div class="login-area area-padding" style="background-size:100% 100%; height:auto !important">
            <div class="login-overlay"></div>
            <div class="table">
                <div class="table-cell">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-offset-3 col-md-6 col-sm-offset-3 col-sm-6 col-xs-12">
                                <div class="login-form signup-form">
                                    <h4 class="login-title text-center">REGISTER</h4>
                                    <div class="row">
                                        <form id="contactForm" method="POST" onsubmit="return checkregis()" class="log-form">
                                        	<div class="col-md-12 col-sm-12 col-xs-12">
                                                <input type="text" id="fname" class="form-control" placeholder="Full Name" onkeypress="return Falias11R1(event)" name="name" required>
                                            </div>
                                            <div class="col-md-12 col-sm-12 col-xs-12">
                                                <input type="text" id="name" class="form-control" placeholder="Username" onkeypress="return Falias11R(event)" name="uname" required>
                                            </div>
                                            <div class="col-md-12 col-sm-12 col-xs-12">
                                                <input type="email" id="email" class="form-control" placeholder="Your Email" name="email" required >
                                            </div>
                                            <div class="col-md-12 col-sm-12 col-xs-12">
                                            	<input type="date" id="_date" class="form-control" placeholder="Date of Birth" name="dob" required/>
                                            </div>
                                            <div class="col-md-12 col-sm-12 col-xs-12 select">
                                                <select class="form-control select-user" name="usertype" id="usertype" required>
                                                	<option value="">Select Usertype</option>
                                                	<option value="1">Visitor</option>
                                                	<option value="2">Content Provider</option>
                                                </select>
                                            </div>
                                            <div class="col-md-12 col-sm-12 col-xs-12">
                                                <input type="password" id="password" class="form-control" placeholder="Password" name="password" required >
                                            </div>
                                            <div class="col-md-12 col-sm-12 col-xs-12">
                                                <input type="password" id="cpass" class="form-control" placeholder="Confirm Password" name="cpass" required >
                                            </div>
                                            <div class="col-md-12 col-sm-12 col-xs-12 text-center">
                                                <div class="check-group flexbox">
                                                    <label class="check-box">
                                                        <input type="checkbox" id="chk" name="chk" class="check-box-input" required>
                                                        <span class="remember-text">I agree terms & conditions</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-12 col-sm-12 col-xs-12 text-center">
                                                <button type="submit" name="register" id="submit" class="slide-btn login-btn">Signup</button>
                                                <p class="text-center" style="color: red;margin-top:10px" id="errmsg"></p>
                                                <?php if(isset($errmsg))
												{
												?>
												<p style="color:red; font-weight:bold;" align="center"> <?php echo $errmsg;?></p>
												<?php
													}
													?>
                                                <div id="msgSubmit" class="h3 text-center hidden"></div> 
                                                <div class="clearfix"></div>
                                            </div>
                                            <div class="col-md-12 col-sm-12 col-xs-12 text-center">
                                                <div class="clear"></div>
                                                <!--<div class="separetor text-center"><span>Or with signup</span></div>-->
                                                <div class="sign-icon">
                                                    <!--<ul>
                                                        <li><a class="facebook" href="#">Facebook</a></li>
                                                        <li><a class="twitter" href="#">twitter</a></li>
                                                        <li><a class="google" href="#">google+</a></li>
                                                    </ul>-->
                                                    <div class="acc-not">have an account?  <a href="login.php">Login</a></div>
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
	function checkregis(){
	var name=$('#name').val();
	var email=$('#email').val();
	var usertype=$('#usertype').val();
	var password=$('#password').val();
	var cpass=$('#cpass').val();
	var filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
	var regularExpression = /^(?=.*[0-9])(?=.*[!@#$%^&*])[a-zA-Z0-9!@#$%^&*]{8,20}$/;

	if(name.trim()==''){
		$('#errmsg').html('* Please Enter Name');
		return false;
	}
	else if(email==''){
		$('#errmsg').html('* Please Enter Email');
		return false;
	}
	else if(!filter.test(email)){
		$('#errmsg').html('* Please Enter valid Email');
		return false;
	}
	else if($('#_date').val()==''){
		$('#errmsg').html('* Please Select Your Date of Birth');
		return false;
	}
	else if(usertype==''){
		$('#errmsg').html('* Please Select Usertype');
		return false;
	}
	else if(password==''){
		$('#errmsg').html('* Please Enter Password');
		return false;
	}
	else if(!regularExpression.test(password)){
		$('#errmsg').html('* Password should have lenght of 8 characters, atleast one number and one special character.');
		return false;
	}
	else if(cpass==''){
		$('#errmsg').html('* Confirm Password');
		return false;
	}
	else if(password!=cpass){
		$('#errmsg').html('* Password Do Not Match');
		return false;
	}
	else if($('#chk').is(":not(:checked)")){
		$('#errmsg').html('* Please check our terms & conditions');
		return false;
	}
	else{
		return true;
	}

}


function Falias11R1(e) {
    var regex = new RegExp("^\s*[\A-Za-z _\]\+\s*$");
    var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);
    if (regex.test(str)) {
        return true;
    }

    e.preventDefault();
    return false;
}

function Falias11R(e) {
    if (e.which == 32){
              
                return false;
            }
   
}

</script>