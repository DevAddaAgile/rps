<?php include 'header.php'; 

$users1=$conn->prepare("select * from users where usertype=? order by user_id desc");
$users1->execute(array(2));
$users=$users1->fetchall();
$num=$users1->rowcount();
?>
<!-- Start Bottom Header -->
        <div class="page-area">
            <div class="breadcumb-overlay"></div>
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="breadcrumb">
                            <div class="section-headline">
                                <h2>Content Creator</h2>
                            </div>
                            <ul>
                                <li class="home-bread"><a href="index.php">Home</a></li>
                                <li>Content Creator</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END Header -->
         <!-- Start Games Area -->
        <div class="games-play-area bg-color-2 area-padding">
            <div class="container">
                
                <div class="row">
                    <?php foreach($users as $user){ ?>
                    <div class="col-md-3 col-sm-3 col-xs-6">
                        <div class="single-user text-center">
                            <?php if($user['image']!=''){ ?>
                            <a href="user-profile.php?username=<?php echo $user['username'];?>"><img src="upload/user/<?php echo $user['image'];?>"></a>
                        <?php }else{ ?>
                            <a href="user-profile.php?username=<?php echo $user['username'];?>"><img src="img/avatar.png"></a>
                        <?php } ?>
                            <h4><a href="user-profile.php?username=<?php echo $user['username'];?>"><?php echo $user['name'];?></a></h4>
                        
                        </div>
                    </div>
                <?php } ?>
                    
                    <!-- End single page -->
                    </div>
                <!-- end Row -->
            </div>
        </div>
        <!-- Games area End -->
<?php include 'footer.php'; ?>