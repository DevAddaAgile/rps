<?php include('config.php');

date_default_timezone_set('Asia/Kolkata');

//echo $_SESSION['adminid'];
if(!isset($_SESSION['adminid']))
{
	echo '<script>window.location.href="index.php"</script>';
}
$full_name = $_SERVER['PHP_SELF'];
        $name_array = explode('/',$full_name);
        $count = count($name_array);
      $page_name = $name_array[$count-1];

if(isset($_SESSION['adminid']))
{
	$conn->query("update tbl_admin set loginstatus=1 where id='".$_SESSION['adminid']."'");
	$sqluser=$conn->query("select * from tbl_admin where id='".$_SESSION['adminid']."'");
$rowuser=$sqluser->fetch();
}


?>



<style>
.ast{ color:red;}
form{ margin-bottom:0 !important;}
.paddingleft0{ padding-left:0 !important;}
.paddingright0{ padding-right:0 !important;}
.marginbottom15{ margin-bottom:15px;}
.sidebar-collapse .image img{ height:30px !important; width:30px !important;}
</style>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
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
    <!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  </head>

	  <body class="hold-transition skin-blue sidebar-mini <?php if($page_name=='step3.php' || $page_name=='step3-edit.php'){?>sidebar-collapse<?php } ?>">


    <div class="wrapper">

      <header class="main-header">
        <!-- Logo -->
        <a href="" class="logo">
          <!-- mini logo for sidebar mini 50x50 pixels -->



	 <span class="logo-mini" style="font-size:13px"><b>Admin</b></span>
          <!-- logo for regular state and mobile devices -->
          <span class="logo-lg"><b>Admin Panel</b></span>




        </a>
        <!-- Header Navbar: style can be found in header.less -->
        <nav class="navbar navbar-static-top" role="navigation">
          <!-- Sidebar toggle button-->
          <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </a>
          <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
              <!--<li class="dropdown notifications-menu">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                  <i class="fa fa-bell-o"></i>
                  <span class="label label-warning">10</span>
                </a>
                <ul class="dropdown-menu">
                  <li class="header">You have 10 notifications</li>
                  <li>
                
                    <ul class="menu">
                      <li>
                        <a href="#">
                          <i class="fa fa-users text-aqua"></i> 5 new members joined today
                        </a>
                      </li>
                      <li>
                        <a href="#">
                          <i class="fa fa-warning text-yellow"></i> Very long description here that may not fit into the page and may cause design problems
                        </a>
                      </li>
                      <li>
                        <a href="#">
                          <i class="fa fa-users text-red"></i> 5 new members joined
                        </a>
                      </li>
                      <li>
                        <a href="#">
                          <i class="fa fa-shopping-cart text-green"></i> 25 sales made
                        </a>
                      </li>
                      <li>
                        <a href="#">
                          <i class="fa fa-user text-red"></i> You changed your username
                        </a>
                      </li>
                    </ul>
                  </li>
                  <li class="footer"><a href="#">View all</a></li>
                </ul>
              </li> -->

              <li class="dropdown user user-menu">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                 
					  <?php if($rowuser['img'] !='')
				  {
					  ?>
                    <img src="upload/admin/<?php echo $rowuser['img']?>" class="img-circle" alt="User Image" style="height:25px; width:25px">
					<?php
				  }
				  else
				  {
					  ?>
					  <img src="dist/img/user.png" class="img-circle" alt="User Image" style="height:25px; width:25px">
					  <?php
				  }
				  ?>
					
                  <span class="hidden-xs"><?php echo $rowuser['name']?> </span>
                </a>
                <ul class="dropdown-menu">
                  <!-- User image -->
                  <li class="user-header">
				  <?php if($rowuser['img'] !='')
				  {
					  ?>
                    <img src="upload/admin/<?php echo $rowuser['img']?>" class="img-circle" alt="User Image" style="height:90px; width:90px">
					<?php
				  }
				  else
				  {
					  ?>
					  <img src="dist/img/user.png" class="img-circle" alt="User Image" style="height:90px; width:90px">
					  <?php
				  }
				  ?>
                    <p>
                      <?php echo $rowuser['name']?> <?php echo $rowuser['lastname']?>

                    </p>
                  </li>
                  <!-- Menu Body -->

                  <!-- Menu Footer-->
                  <li class="user-footer">
                    <div class="pull-left">
                      <a href="profile.php" class="btn btn-default btn-flat">Profile</a>
                    </div>
                    <div class="pull-right">
                      <a href="logout.php" class="btn btn-default btn-flat">Sign out</a>
                    </div>
                  </li>
                </ul>
              </li>
              <!-- Control Sidebar Toggle Button -->

            </ul>
          </div>
        </nav>
      </header>
