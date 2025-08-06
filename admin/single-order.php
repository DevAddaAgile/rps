<?php
include('header.php');
include('nav.php');




$fetchsingleorder=$conn->query("select * from orders where order_id='".$_GET['orderid']."'");
$rowsingleorder=$fetchsingleorder->fetch();

$fetchsingleorder1=$conn->query("select * from orders where order_id='".$_GET['orderid']."'");
$single=$fetchsingleorder1->fetch();


$fetchU=$conn->query("select * from users where user_id='".$single['user_id']."'");
$rowU=$fetchU->fetch();

$fetchB=$conn->query("select * from billing_add where userid='".$single['user_id']."'");
$rowB=$fetchB->fetch();

$char='1234567890';
$tran=substr(str_shuffle($char),0,6);





if(isset($_GET['status']))
{
	
	
	
	if($_GET['status']==1)
	{
		$orderstatus="Your order has been approved";
		
		$emailmsg="You will receive an email when the items in your order are delivered. Meanwhile you can check the status of your order.";
		$del=$conn->query("update  orders set  shipping_status='".$_GET['status']."',date=date where order_id='".$_GET['orderid']."'");
	}
	if($_GET['status']==2)
	{
		$orderstatus="Your order has been processed";
		
			$emailmsg="You will receive an email when the items in your order are delivered. Meanwhile you can check the status of your order.";
			$del=$conn->query("update  orders set  shipping_status='".$_GET['status']."',date=date where order_id='".$_GET['orderid']."'");
		
		
	}
	if($_GET['status']==3)
	{
		$orderstatus="Your order has been shipped";
		
			$emailmsg="You will receive an email when the items in your order are delivered. Meanwhile you can check the status of your order.";
			$del=$conn->query("update  orders set  shipping_status='".$_GET['status']."',shipping_date='".date('Y-m-d H:i:s')."',date=date where order_id='".$_GET['orderid']."'");
	}
	
	if($_GET['status']==4)
	{
		$orderstatus="Your order has been delivered";
		
			$emailmsg="Your order has been delivered successfully. Thank You !";
			$del=$conn->query("update  orders set  shipping_status='".$_GET['status']."',delivery_date='".date('Y-m-d H:i:s')."',date=date where order_id='".$_GET['orderid']."'");
	}
	if($_GET['status']==5)
	{
		$orderstatus="Your order has been cancelled";
		
			$emailmsg="";

		$del=$conn->query("update  orders set  shipping_status='".$_GET['status']."',refund_status=1,date=date where order_id='".$_GET['orderid']."'");
	
	}
	
	
	
	$to =$rowU['email'];
$subject = "[Judy Touch] Order Summary";
$message='<div style="border:5px solid #000">
                <center>
                <div style="padding:20px; background:#fff">
                <img src="http://judytouch.com/images/logo.jpg" style="height:100px">
                </div>
                </center>
                <div style="padding:20px 30px; box-shadow:0 0 5px #000">
                
                <p>Hello '.$rowU['name'].'</p>
                <p>'.$orderstatus.'</p>
                <p><strong>Order ID :</strong> '.$_GET['orderid'].'</p>';'


<p>Thanking You</p>
				<p>Judy Touch</p>
				</div>';

		
		$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

// More headers
$headers .= "From:Judy's Touch <judy@judytouch.com>\r\n";


$mail=mail($to,$subject,$message,$headers);
	
	if($del)
	{
		
			echo '<script>window.location.href="single-order.php?orderid='.$_GET['orderid'].'&sucmsg=Order has been '.$orderstatus.' successfully "</script>';
		
	
	}
	else{
		
	}
	
	
}
?>
<script>

function shipping1(srt)
{
	
	var orderid="<?php echo $_GET['orderid']?>";
	
	
	window.location.href="single-order.php?orderid="+orderid+"&status="+srt;
	
}
</script>

<div class="content-wrapper">
        <!-- Content Header (Page header) -->
       

        <!-- Main content -->
        <section class="content">
          <div class="row">
		
          
				
			<div class="col-md-12">
			<?php
			 if(isset($_GET['sucmsg']))
				{
					?>
					<p style="color:#2ecc71; font-weight:bold" align="center"><i class="fa fa-check"></i> <?php echo $_GET['sucmsg'];?></p>	
				<?php
                }
				?>
              <!-- general form elements -->
              <div class="box ">
                <div class="box-header with-border">
                  <h3 class="box-title">Order Details</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
				
               
                  <div class="box-body">
				
				
				  <div class="col-md-8 col-sm-8">
				  <h3 style="color:#00C700"><?php echo $single['order_id']?></h3>
				  <p>Date : <?php echo date('d M Y h:i A',strtotime($single['date']));?></p>
				  <p>User : <strong ><span  style="color:#1abc9c"><i class="fa fa-user"></i> <?php echo $rowU['name']?></span></strong></p>				
						
							<p>Status : <strong style="color:#2ecc71">Booked</strong></p>
				  </div>
				  <div class="col-md-4 col-sm-4">
					<h3>Billing Address</h3>
					<table class="table table-striped">
						<tr>
							<td><strong>Name</strong></td>
							<td><?php echo $rowB['billing_name'];?></td>
						</tr>
						<tr>
							<td><strong>Email</strong></td>
							<td><?php echo $rowB['billing_email'];?></td>
						</tr>
						<tr>
							<td><strong>Phone</strong></td>
							<td><?php echo $rowB['billing_phone'];?></td>
						</tr>
						<tr>
							<td><strong>City</strong></td>
							<td><?php echo $rowB['billing_city'];?></td>
						</tr>
						<tr>
							<td><strong>State</strong></td>
							<td><?php echo $rowB['billing_state'];?></td>
						</tr>
						<tr>
							<td><strong>Zipcode</strong></td>
							<td><?php echo $rowB['billing_zip'];?></td>
						</tr>
						<tr>
							<td><strong>Address</strong></td>
							<td><?php echo $rowB['billing_address'];?></td>
						</tr>
						

					</table>
				
					</div>
					
				 
				  </div>
				  </div>
				  
				  
				  <div class="box ">
                <div class="box-header with-border">
                  <h3 class="box-title">Description</h3>
                </div><!-- /.box-header -->
                <!-- form start -->
				
               
                  <div class="box-body">
				<table class="table table-striped">
								<tr>
								<td>Sl No</td>
								<td>Game Image</td>
								<td>Game Title</td>
							
								<td>Price</td>
								</tr>
								<?php 
								
									$fetchproduct=$conn->query("select * from game where game_id='".$rowsingleorder['product_id']."'");
									$rowproduct=$fetchproduct->fetch();
									?>
									
								<tr>
								<td>1</td>
								<td>
								<img src="../upload/feature/<?php echo $rowproduct['game_feature_img']?>" class=" thumbnail" style="width:100px ; height:100px;" >
								</td>
								<td>
								<?php echo $rowproduct['game_title']?>
								</td>
								
								<td>
								$ <?php echo $rowsingleorder['price'] ;?>
								</td>
								</tr>
								<tr>
								<td colspan="2"></td>
								<td style="text-align: right">Total</td>
								<td ><strong>$ <?php echo number_format($rowsingleorder['price'],2);?></strong> </td>
								</tr>
								</table>
				  </div>
				  </div>
			
				  </div>
			
			
			
			
            <!-- right column -->
            <!--/.col (right) -->
    
        </section><!-- /.content -->
      </div>
	
	  

    <!--  <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>-->
    <!-- Bootstrap 3.3.5 -->
	<script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
	<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.0/themes/base/jquery-ui.css">
 

  <script src="https://code.jquery.com/ui/1.12.0/jquery-ui.js"></script>
  <script>
  $( function() {
    $( "#datepicker" ).datepicker({
      changeMonth: true,
      changeYear: true
    });
  } );
  </script>

<?php
include('footer.php');
?>