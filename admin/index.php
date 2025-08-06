<?php
include('config.php');

if(isset($_POST['submit']))
{
	$user=$_POST['userid'];
	$pass=$_POST['password'];
	//$usertype=$_POST['usertype'];

if(empty($user))
	{
		$msg1="Please enter your email";
	}

	elseif(empty($pass))
	{
		$msg1="Please Enter Password";
	}

	else
	{

		$s= $conn->prepare("select * from tbl_admin where email=? and password=?");
	$statement=$s->execute(array($user,md5($pass)));
		
		$num_admin = $s->rowCount();
$row_admin = $s->fetch();
		if($num_admin>0)
		{
			
			 $_SESSION['adminid']=$row_admin['id'];
		
			$_SESSION['adminfname']=$row_admin['name'];
			$_SESSION['adminlname']=$row_admin['lastname'];
			$_SESSION['adminemail']=$row_admin['email'];
			$_SESSION['adminphone']=$row_admin['phone'];
			$_SESSION['usertype']=$row_admin['usertype'];
			echo '<script>'."window.location.href = 'profile.php'".'</script>';
			
		}
		else
		{
			$msg1="Username and password do not exist";
		}
	}
}
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Admin- RPS</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.5 -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
    <!-- iCheck -->
    

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  </head>
  <body class="hold-transition login-page" style="background:url('../img/banner.jpg') no-repeat; background-size: 100% 100%;">
    <div class="login-box">
      <div class="login-logo">
      <center><h1>Admin Login</h1></center>
        

      </div><!-- /.login-logo -->
      <div class="login-box-body">
        <p class="login-box-msg">Sign in to start</p>
         <?php if(isset($msg1))
				{
					?>
				<p class="text-danger" align="center"><i class="fa fa-times"></i> <?php echo $msg1;?></p>
				<?php
                }
               ?>
        <form action="" method="post">
          <div class="form-group has-feedback">
            <input type="text" class="form-control" placeholder="Email" name="userid">
            <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
          </div>
          <div class="form-group has-feedback">
            <input type="password" class="form-control" placeholder="Password" name="password">
            <span class="glyphicon glyphicon-lock form-control-feedback"></span>
          </div>
          <!--<div class="form-group has-feedback">
            <select class="form-control"  name="usertype">
            <option value="">Select Usertype</option>
            <option value="1">Master Admin</option>
            <option value="2">Super Admin</option>
            <option value="3">Admin</option>
            <option value="4">User</option>

            </select>

          </div>-->
          <div class="row">
            <div class="col-xs-8">

            </div><!-- /.col -->
            <div class="col-xs-4">
              <button type="submit" class="btn btn-primary btn-block btn-flat" name="submit">Sign In</button>
            </div><!-- /.col -->
          </div>
        </form>
<!--<a href="register.php" class="text-center">Create a new account</a> -->
        <!-- /.social-auth-links -->



      </div><!-- /.login-box-body -->
    </div><!-- /.login-box -->

    <!-- jQuery 2.1.4 -->
    <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <!-- Bootstrap 3.3.5 -->
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <!-- iCheck -->
   
  </body>
</html>
