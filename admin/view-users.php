<?php
include('header.php');
include('nav.php');

$all_users = $conn->prepare("SELECT * FROM users ORDER BY user_id ASC");
$all_users->execute();
$row = $all_users->fetchall();
$nS = $all_users->rowCount(); 

if(isset($_GET['st'])){
  $update = $conn->prepare("UPDATE users SET status=? WHERE  user_id=?");
  $update->execute(array($_GET['st'],$_GET['id']));
  print('<script>window.location.href="view-users.php"</script>');
}

if(isset($_GET['delid'])){
  $del = $conn->prepare("DELETE FROM users WHERE user_id=?");
  $del->execute(array($_GET['delid']));
  print('<script>window.location.href="view-users.php"</script>');
}


?>

<style>
td{ vertical-align:middle !important;}
</style>

<div class="content-wrapper">
        <!-- Content Header (Page header) -->
        

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <!-- /.box -->

              <div class="box">
                <div class="box-header">
                  <h3 class="">Users (<?php echo $nS;?>)</h3>
                  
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
                  

                  <table id="example1" class="table table-bordered" style="text-align:center">
                    <thead>
                      <tr>
                        <td><strong>Sl No.</strong></td>
                        <td><strong>Image</strong></td>
                        <td><strong>Usertype</strong></td>
                        <td><strong>Name</strong></td>
                        <td><strong>Email</strong></td>
                        <td><strong>Current Status</strong></td>
                        <td><strong>Change Status</strong></td>                        
                        <td><strong>Action</strong></td>
					
                      </tr>
                    </thead>
                    <tbody>
                    <?php
                    $i=1;
					foreach($row as $rowS)
          			{

          				if($rowS['image']!=''){
          					$image = '../upload/user/'.$rowS['image'];
          				}
          				else{
          					$image = 'dist/img/user.png';
          				}
						?>
                  <tr>
                    <td><?php echo $i;?></td>
                    <td><img src="<?php echo $image;?>" style="height:50px; width:50px"/></td>
                    <td><?php if($rowS['usertype']==1){ echo "Visitor"; }elseif($rowS['usertype']==2){ echo "Content Provider"; } ?></td>
          			    <td><?php echo $rowS['name']?></td>
                    <td><?php echo $rowS['email']?></td>
                    <td><?php if($rowS['status']==1){ ?><strong style="color: #00c700">Active</strong><?php } else{ ?><strong style="color:red">Suspended</strong></a><?php } ?></td>
                    <td><?php if($rowS['status']==1){ ?><a href="view-users.php?st=0&id=<?= $rowS['user_id'];?>" class="btn btn-danger">Suspend this user</a><?php } else{ ?><a href="view-users.php?st=1&id=<?= $rowS['user_id'];?>" class="btn btn-success">Activate this user</a><?php } ?></td>
					           <td><a href="view-users.php?delid=<?php echo $rowS['user_id'];?>" onclick="return confirm('Are You Sure?')" style="color: red" ><i class="fa fa-trash"></i>Delete</a></td>
                         
                      </tr>
                      <?php
					  $i++;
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
        $("#example1").DataTable({"sort":false});
      });
    </script> 

<?php include 'footer.php'; ?>