<aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">
          <!-- Sidebar user panel -->
          <div class="user-panel">
            <div class="pull-left image">

			  <?php if($rowuser['img'] !='')
				  {
					  ?>
                    <img src="upload/admin/<?php echo $rowuser['img']?>" class="img-circle" alt="User Image" style="height:45px; width:45px" >
					<?php
				  }
				  else
				  {
					  ?>
					  <img src="dist/img/user.png" class="img-circle" alt="User Image" style="height:45px; width:45px;">
					  <?php
				  }
				  ?>
            </div>
            <div class="pull-left info">
              <p><?php echo $rowuser['name']?> </p>
			 

            </div>
          </div> 

          <!-- search form -->

          <!-- /.search form -->
          <!-- sidebar menu: : style can be found in sidebar.less -->
          <ul class="sidebar-menu">




		
			         <li class="<?php if($page_name=='profile.php' ){?>active<?php }?>">
                  <a href="profile.php"><i class="fa fa-user"></i> <span>Profile</span></a>

                </li>
                <li class="<?php if($page_name=='view-users.php' ){?>active<?php }?>">
                  <a href="view-users.php"><i class="fa fa-users"></i> <span>All Users</span></a>

                </li>
                <li style="background: #fbb214;" class="treeview <?php if($page_name=='booked-order.php'    ){?>active<?php }?>">
              <a href="booked-order.php">
                <i class="fa fa-shopping-cart"></i> <span>View Orders</span>
              </a>
            </li>
			       <li style="background: #fbb214;" class="treeview <?php if($page_name=='money-request.php'    ){?>active<?php }?>">
              <a href="money-request.php">
                <i class="fa fa-google-wallet"></i> <span>All Money Request</span>
              </a>
            </li>

                 <!--<li style="background: #fbb214;" class="treeview <?php if($page_name=='delivered-order.php'){?>active<?php }?>">
                        <a href="delivered-order.php">
                          <i class="fa fa-shopping-cart"></i> <span>Completed Courses</span>
                        </a>
                      </li>

              <li style="background: #fbb214;" class="treeview <?php if($page_name=='cancelled-order.php'    ){?>active<?php }?>">
                        <a href="cancelled-order.php">
                          <i class="fa fa-shopping-cart"></i> <span>View Cancelled Orders</span>
                        </a>
                      </li> -->   
				    <li>
              <a href="logout.php">
                <i class="fa fa-sign-in"></i> <span>Logout</span>
              </a>
            </li>

          </ul>
        </section>
        <!-- /.sidebar -->
      </aside>
