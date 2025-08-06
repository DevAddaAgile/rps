<?php include('header.php');
include('nav.php');

if(isset($_POST['submit']))
{
	$name=$_POST['name'];
	$lastname=$_POST['lastname'];
	$email=$_POST['email'];
	$phone=$_POST['phone'];
	//$paypal=$_POST['paypal'];
	
	if(empty($name))
	{
		$errmsg="Please Enter Your Name";
	}
	elseif(empty($lastname))
	{
		$errmsg="Please Enter Your lastname";
	}
	elseif(empty($email))
	{
		$errmsg="Please Enter Your Email";
	}
	elseif (!preg_match("/([a-z0-9_]+|[a-z0-9_]+\.[a-z0-9_]+)@(([a-z0-9]|[a-z0-9]+\.[a-z0-9]+)+\.([a-z]{2,4}))/i", $email))
	{
		
		$errmsg="Please enter valid email";
	}
	elseif(empty($phone))
	{
		$errmsg="Please Enter Your Phone Number";
	}
	
	
	else
	{
		if($_FILES['imgfile']['name']=='')
		{
		
			$sqlupdate=$conn->query("update tbl_admin set name='".$name."',lastname='".$lastname."',email='".$email."' ,phone='".$phone."' where id='".$_SESSION['adminid']."'");
		
		
		
			
			if($sqlupdate)
			{
				echo '<script>window.location.href="profile.php?sucmsg=Your Profile Successfully Updated"</script>';
			}
			else
			{
				$errmsg="Something Went Wrong ! Try Again";
			}
			
			
		}
		else
		{
		
		if (($_FILES["imgfile"]["type"] == "image/gif")  || ($_FILES["imgfile"]["type"] == "image/jpeg") || ($_FILES["imgfile"]["type"] == "image/jpg") || ($_FILES["imgfile"]["type"] == "image/png"))
		{
			$newname=uniqid().$_FILES['imgfile']['name'];
			$path='upload/admin/'.$newname;
			
		
			$sqlupdate=$conn->query("update tbl_admin set name='".$name."',lastname='".$lastname."',email='".$email."', phone='".$phone."', img='".$newname."' where id='".$_SESSION['adminid']."'");
			
			move_uploaded_file($_FILES['imgfile']['tmp_name'],$path);
			if($sqlupdate)
			{
				
				echo '<script>window.location.href="profile.php?sucmsg=Your Profile Successfully Updated"</script>';
			}
			else
			{
				$errmsg="Something Went Wrong ! Try Again";
			}
			}
			
			else
			{
				$errmsg="Please upload valid image";
			}
		
	
			
		}
	}
	
}



?>
<script>
function changepassword()
{
	var password=$("#password").val();
	
	if(password=='')
	{
		alert("Plesae Enter Password");
	}
	else
	{
		$.ajax({
			type:'POST',
			url:'changepassword.php',
			data:'pass='+password,
			success:function(data){
				$('#result').html(data);
			}
		})
	}
}
</script>
<div class="content-wrapper">
        <!-- Content Header (Page header) -->
        

        <!-- Main content -->
        <section class="content">

          <div class="row">
            <div class="col-md-3">

              <!-- Profile Image -->
              <div class="box box-primary">
                <div class="box-body box-profile">
                 
				  
				   <?php if($rowuser['img'] !='')
				  {
					  ?>
                    <img src="upload/admin/<?php echo $rowuser['img']?>" class="img-responsive img-circle" alt="User Image" style="height:200px; width:200px;">
					<?php
				  }
				  else
				  {
					  ?>
					  <img src="dist/img/user.png" class="img-responsive img-circle" alt="User Image" style="height:200px; width:200px;">
					  <?php
				  }
				  ?>
                  <h3 class="profile-username text-center"><?php echo $rowuser['name']?> <?php echo $rowuser['lastname']?></h3>
                  

                  <ul class="list-group list-group-unbordered">
				  <li class="list-group-item">
                      <b><i class="fa fa-envelope"></i> </b> <a class="pull-right"><?php echo $rowuser['email']?></a>
                    </li>
                    <li class="list-group-item">
                      <b><i class="fa fa-phone"></i> </b> <a class="pull-right"><?php echo $rowuser['phone']?></a>
                    </li>

                    
                  </ul>

                 
                </div><!-- /.box-body -->
              </div><!-- /.box -->

              <!-- About Me Box -->
              <!-- /.box -->
            </div><!-- /.col -->
            <div class="col-md-6">
              <div class="nav-tabs-custom">
                <ul class="nav nav-tabs">
                  
                  <li class="active"><a href="#settings" data-toggle="tab">Settings</a></li>
                  <li><a href="#changepassword" data-toggle="tab">Change Password</a></li>
                </ul>
                <div class="tab-content">
                  

                  <div class="active tab-pane" id="settings">
                    <form class="form-horizontal" method="post" action=""  enctype="multipart/form-data" onsubmit="return checkform()">
                    <div class="form-group">
                        <label for="inputName" class="col-sm-2 control-label"></label>
                        
                        <?php
                        if(isset($errmsg))
						{
						?>
                        <label for="inputName" class="col-sm-10 control-label" style="color:red; text-align:left"><i class="fa fa-times"></i> <?php echo $errmsg;?></label>
                        <?php
						}
						if(isset($_GET['sucmsg']) && !isset($errmsg) )
						{
						?>
                        <label for="inputName" class="col-sm-10 control-label" style="color:green; text-align:left"><i class="fa fa-check"></i> <?php echo $_GET['sucmsg'];?></label>
                        <?php
						}
						?>
                      </div>
                    
                      <div class="form-group">
                        <label for="inputName" class="col-sm-2 control-label">First Name</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="fname" placeholder="First Name" value="<?php echo $rowuser['name']?>" name="name" onkeypress='return lettersOnly(event)'>
                        </div>
                      </div>
					  <div class="form-group">
                        <label for="inputName" class="col-sm-2 control-label">Last Name</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="lname" placeholder="Last Name" value="<?php echo $rowuser['lastname']?>" name="lastname" onkeypress='return lettersOnly(event)'>
                        </div>
                      </div>
					  <div class="form-group">
                        <label for="inputName" class="col-sm-2 control-label">Email</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="email" placeholder="Email" value="<?php echo $rowuser['email']?>" name="email">
                        </div>
                      </div>
                      <div class="form-group">
                        <label for="inputEmail" class="col-sm-2 control-label">Phone</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="phone" placeholder="Phone" value="<?php echo $rowuser['phone']?>" name="phone" onkeypress='return isNumberKey(event)'>
                        </div>
                      </div>
					  	   <!--<div class="form-group">
                        <label for="inputName" class="col-sm-2 control-label">Paypal Email</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="inputName" placeholder="Email" value="<?php echo $rowuser['paypal']?>" name="paypal">
                        </div>
                      </div>-->
                     
                      <div class="form-group">
                        <label for="inputExperience" class="col-sm-2 control-label">Image</label>
                        <div class="col-sm-10">
                          <input type="file" name="imgfile" onchange="checkimg" id="imgfile"  />
                        </div>
                      </div>
                      
                      
                      <div class="form-group">
                        <div class="col-sm-offset-2 col-sm-10">
                          <button type="submit" class="btn btn-success mybtn" name="submit">Submit</button>
                        </div>
                      </div>
                    </form>
                  </div><!-- /.tab-pane -->
                  <div class="tab-pane" id="changepassword">
                    <!-- The timeline -->
                    <form class="form-horizontal" method="post" action="">
                     <div class="form-group">
                     <div id="result"></div>
                     </div>
                      
                      <div class="form-group">
                        <label for="inputName" class="col-sm-2 control-label">Password</label>
                        <div class="col-sm-10">
                          <input type="password" class="form-control" id="password" placeholder="Password" name="password">
                        </div>
                    
                 
                      </div>
                      
                      
                      <div class="form-group">
                        <div class="col-sm-offset-2 col-sm-10">
                          <button type="button" class="btn btn-success" onclick="changepassword()">Submit</button>
                        </div>
                      </div>
                    </form>
                    
                  </div>
                </div><!-- /.tab-content -->
              </div><!-- /.nav-tabs-custom -->
            </div><!-- /.col -->
            <div class="col-md-3" >

              <!-- Profile Image -->
             &nbsp;

              <!-- About Me Box -->
              <!-- /.box -->
            </div>
          </div><!-- /.row -->
		 

        </section><!-- /.content -->
      </div>
      <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <!-- Bootstrap 3.3.5 -->
    <script src="bootstrap/js/bootstrap.min.js"></script>
	
<?php 
	  include('footer.php');
?>