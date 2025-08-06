<?php
include('header.php');
include('nav.php');

$sqlFol1=$conn->query("select * from money_request order by id desc");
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
                  <h3 class="">Money Request Details (<?php echo $nS;?>)</h3>
                </div><!-- /.box-header -->
                <div class="box-body table-responsive">
                  <table id="example1" class="table table-bordered table-striped" style="text-align:center">
                    <thead>
                      <tr style="font-weight:bold">
                          <td>Sl No</td>
						              <td>User</td>
                          <td>Withdrawal Option</td>
						              <td>Total Amount</td>
                          <td>Date</td>
                        </tr>
                    </thead>
                    <tbody>
                   <?php $i=1; while($rowOrder1=$sqlFol1->fetch())
					  {
						  
						  $sqlP1=$conn->query("select * from users where user_id='".$rowOrder1['userid']."'");
						  $rowP1=$sqlP1->fetch();

              $bank = $conn->query("select * from banking_details where userid='".$rowOrder1['userid']."' ");
              $bank1 = $bank->fetch();

              if($rowOrder1['withdrawal_method']==1){
                $method = 'On Bank Account';
                $holder_name = $bank1['holder_name'];
                $branch = $bank1['branch_name'];
                $account = $bank1['account_number'];
                $code = $bank1['Ifsc_code'];
              }
              elseif($rowOrder1['withdrawal_method']==2){
                $method = 'On Paypal';
                $email = $rowP1['paypal_email'];
              }
              elseif($rowOrder1['withdrawal_method']==3){
                $method = 'On Payoneer';
                $email = $rowP1['payoneer_email'];
              }
              else{
                $method = 'On Zelle';
                $email = $rowP1['zelle_email'];
              }
              
						  ?>
                        <tr>
                          <td><?= $i;?></td>
						  <td><span  style="color:#1abc9c" ><i class="fa fa-user"></i> <?php echo $rowP1['name']?></span></td>
                         <td><?php if($rowOrder1['withdrawal_method']==1){ echo $method;?><br><span><?= $holder_name;?></span><br><span><?= $branch;?></span><br><span><?= $account;?></span><br><span><?= $code;?></span><?php } else{ echo $method; ?><br><span><?= $email;?></span><?php } ?></td>
                          <td><span class="label label-success">$ <?php echo number_format($rowOrder1['request_amount']);?></span></td> 
                          <td><?= date('d M,Y',strtotime($rowOrder1['date']));?></td>           
                        </tr>
                        <?php
						$i=$i+1;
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