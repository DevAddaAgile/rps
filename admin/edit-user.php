<?php
include('header.php');
include('nav.php');
?>
<form role="form" method="post" action="" enctype="multipart/form-data">
<div class="content-wrapper">
        <!-- Content Header (Page header) -->


        <!-- Main content -->
        <section class="content">
          <div class="row">

            <!-- left column -->
            <div class="col-md-8">
              <!-- general form elements -->
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title"><?php if(!isset($_SESSION['lang'])){ ?> Edit User<?php } else{ echo $fetch[59][0]; } ?></h3>
                </div><!-- /.box-header -->
                <!-- form start -->

                  <div class="box-body">
         <?php if(isset($msg1))
				{
					?>
				<p style="color:#e74c3c; font-weight:bold" align="center"><i class="fa fa-times"></i> <?php echo $msg1;?></p>
				<?php
                }
				if(isset($sucmsg))
				{
					?>
					<p style="color:#2ecc71; font-weight:bold" align="center"><i class="fa fa-check"></i> <?php echo $sucmsg;?></p>
					<?php
				}
               ?>
                       <div class="form-group">
                        <label for="exampleInputEmail1">Change status</label>
                        <select class="form-control" name="usertype" required>
                          <option value="">Select</option>
                          <option value="1" <?php if($rowcust['status']==1){ ?> selected="selected" <?php } ?>>Active</option>
                          <option value="3" <?php if($rowcust['status']==3){ ?> selected="selected" <?php } ?>>Deactivated</option>
                        <?php } ?>
                          <option value="4" <?php if($rowcust['usertype']==4){ ?> selected="selected" <?php } ?>><?php if(!isset($_SESSION['lang'])){ ?> Delivery Boy <?php } else{ echo $fetch[39][0]; } ?></option>
                        </select>
                      </div>
					            <div class="form-group">
                      <label for="exampleInputEmail1">Name</label>
                      <input type="text" class="form-control" id="exampleInputEmail1" placeholder="Enter Name" name="name" value="<?php echo $rowcust['name'];?>" required>
                      </div>

                      <div class="form-group">
                      <label for="exampleInputEmail1">Email</label>
                      <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo $rowcust['email'];?>" readonly="readonly">
                    </div>

                    <div class="form-group">
                      <label for="exampleInputEmail1">Phone No.</label>
                      <input type="text" class="form-control" id="exampleInputEmail1"  value="<?php echo $rowcust['mobile'];?>" readonly>
                    </div>
                   
                    <div class="form-group">
                        <label for="exampleInputEmail1">Address</label>
            <textarea class="form-control" name="present_add" required><?php echo stripslashes($rowcust['present_add']);?></textarea>
            </div>
            <div class="form-group">
            <label for="exampleInputEmail1">City</label>
                      <input type="text" class="form-control" id="city" placeholder="Enter City" name="city" value="<?php echo $rowcust['city'] ;?>" required>
                      </div>
                      <div class="form-group">
                      <label for="exampleInputEmail1">State</label>
                      <input type="text" class="form-control" id="exampleInputEmail1" placeholder="Enter State" name="state" value="<?php echo $rowcust['state'] ;?>" required>
                      </div>
                      <div class="form-group">
                      <label for="exampleInputEmail1">Country</label>
                      <input type="text" class="form-control" id="exampleInputEmail1" placeholder="Enter Country" name="country"   value="<?php echo $rowcust['country'] ;?>" required>
                      </div>
                      <div class="form-group">
                      <label for="exampleInputEmail1">Zipcode</label>
                      <input type="text" class="form-control" id="exampleInputEmail1" placeholder="Enter Zipcode" name="zipcode" value="<?php echo $rowcust['pin_code'] ;?>"  required>
                      </div>
                      <div class="form-group">
                        <label for="exampleInputEmail1">Upload Image</label>
                        <input type="file" name="img" >
                      </div>
                      <div class="form-group">
                        <img src="<?= $rowcust['img'];?>" style="height:100px;width:100px;" alt="User">
                      </div>
	                  <div class="box-footer">
				        <button type="submit" name="update" class="btn btn-primary" name="submit">Update</button>
				       </div>

                  </div><!-- /.box-body -->

              </div><!-- /.box -->

         </div>

			</div>


            <!-- right column -->
            <!--/.col (right) -->

        </section><!-- /.content -->
      </div>
	  </form>


    <!--  <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>-->
    <!-- Bootstrap 3.3.5 -->

	<script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>

<script>
function isNumberKey(e) {
    var regex = new RegExp("^[0-9-]+$");
     var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);
    if (regex.test(str)) {
        return true;
    }
    e.preventDefault();
    return false;
}
</script>

<?php include 'footer.php'; ?>