<?php
include('header.php');
include('nav.php');


	$sqlFol1=$conn->query("select * from orders where status=1  order by id desc");
	$nS=$sqlFol1->rowCount();

?>

<div class="content-wrapper">
        <!-- Content Header (Page header) -->
        

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <!-- /.box -->

              <div class="box">
                <div class="box-header">
                  <h3 class="">Orders (<?php echo $nS;?>)</h3>
               
                  <?php
				     
                  if(isset($_GET['sucmsg']))
				  {
				  ?>
                  <center><h3 class="box-title" style="color:green;"><i class="fa fa-check"></i> <?php echo $_GET['sucmsg'];  ?> </h3></center>
                  <?php
				  }
				  if(isset($errmsg))
				  {
					  ?>
                      <center><h3 class="box-title" style="color:red"><i class="fa fa-times"></i> <?php echo $errmsg;  ?> </h3></center>
                      <?php
				  }
				  ?>
                </div><!-- /.box-header -->
                <div class="box-body table-responsive">
                  <table id="example1" class="table table-bordered table-striped" style="text-align:center">
                    <thead>
                      <tr style="font-weight:bold">
                          <td>Order ID</td>
                          <td>Game</td>
						              <td>User</td>
                   
						              <td>Price</td>
                          <td>Status</td>
                          <td>Date</td>
						              <td>View Details</td>
                        </tr>
                    </thead>
                    <tbody>
                   <?php while($rowOrder1=$sqlFol1->fetch())
					        {
                    $game=$conn->prepare("select * from game where game_id=?");
                    $game->execute(array($rowOrder1['product_id']));
                    $rowproduct=$game->fetch();

                    $user=$conn->prepare("select * from users where user_id=?");
                    $user->execute(array($rowOrder1['user_id']));
                    $rowP1=$user->fetch();
                   ?>
                        <tr>
                          <td><a href="single-order.php?orderid=<?php echo $rowOrder1['order_id']?>"> <?php echo $rowOrder1['order_id']?></a></td>
                          <td><?php echo $rowproduct['game_title'];?></td>
						  
						  <td><span  style="color:#1abc9c" ><i class="fa fa-user"></i> <?php echo $rowP1['name']?></span></td>
                         
                          <td><span class="label label-success">$ <?php echo number_format($rowOrder1['price'],2);?></span></td>
						  
						  <td>
                        <strong style="color:#2ecc71">Booked</strong>
                          
                          </td>
                         
						  
						  <td>
                       <?php echo date('d M Y h:i A',strtotime($rowOrder1['date']))?>
                          
                          </td>
						    <td><a href="single-order.php?orderid=<?php echo $rowOrder1['order_id']?>" ><i class="fa fa-eye"></i> View Details</a></td>
                        </tr>
                        <?php
						
					  }
					  ?>
                    </tbody>
                    
                  </table>
                </div><!-- /.box-body -->
              </div><!-- /.box -->
            </div><!-- /.col -->
          </div><!-- /.row -->
        </section><!-- /.content -->
      </div>
     <link rel="stylesheet" href="plugins/datatables/dataTables.bootstrap.css">
  <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <!-- Bootstrap 3.3.5 -->
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <!-- DataTables -->
    <script src="plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="plugins/datatables/dataTables.bootstrap.min.js"></script> 
    <script>
      $(function () {
  
        $('#example1').DataTable({
          "paging": true,
          "lengthChange": false,
          "searching": false,
          "ordering": false,
          "info": true,
          "autoWidth": false,
		  
        });
      });
    </script>   
<?php
include('footer.php');
?>