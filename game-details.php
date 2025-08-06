<?php include 'header.php'; 




if(isset($_SESSION['user_id']))
{
    $loginsql1 = $conn->query("select * from users where user_id = '".$_SESSION['user_id']."'");
    $logindet1=$loginsql1->fetch();

    $paid_member = $conn->query("select * from orders where user_id = '".$_SESSION['user_id']."' and product_id='".$_GET['gd']."' and status=1 ");
    $chk_member=$paid_member->rowCount();


    }
else{
    $chk_member=0;
}




$game_details=$conn->prepare("select * from game where game_id=?");
$game_details->execute(array($_GET['gd']));
$game=$game_details->fetch();



if(isset($_POST['reviewsubmit']))
{
    $check=$conn->query("select * from product_review where pr_product_id='".$_GET['gd']."' and pr_email='".$_POST['email']."'");
    $num=$check->rowCount();
    
    if($num>0)
    {
        
        echo '<script>window.location.href="game-details.php?gd='.$_GET['gd'].'&errmsg=You have already reviewed this game"</script>';
    }
    else{
    
    $insertreview=$conn->query("insert into product_review set pr_name='".$_POST['name']."',pr_email='".$_POST['email']."',pr_rating='".$_POST['rating4']."',pr_review='".addslashes($_POST['review'])."',pr_product_id='".$_GET['gd']."'");
    
    $check1=$conn->query("select * from product_review where pr_product_id='".$_GET['gd']."'");
    $num1=$check1->rowCount();
    $totalrating=$check1->fetchAll();

    $tr='';
    foreach($totalrating as $totalrating1)
    {
        $tr +=$totalrating1['pr_rating'];
    }
    $avg=$tr/$num1;

    $avgrating=$conn->prepare("update game set game_rating=? where game_id=?");
    $avgrating->execute(array($avg,$_GET['gd']));


    if($insertreview)
    {
        echo '<script>window.location.href="game-details.php?gd='.$_GET['gd'].'&msg=Thank you for your review"</script>';
    }
    else{
        $errmsg="Something went wrong try again";
    }
    }
}


$showreview=$conn->prepare("select * from product_review where pr_product_id=? order by pr_id desc");
$showreview->execute(array($_GET['gd']));
$check2=$showreview->rowCount();
$showreview=$showreview->fetchAll();


?>
<link rel='stylesheet'  href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css' type='text/css' media='all' />
<style>
    @media(max-width: 767px){
        .star-rate{font-size: 15px;}
    }
    .review-cl{
        text-align: left;
        background: #333;
        border: #333;
    }
    
    .rating { 
                border: none;
                float: left;
            }
 
            .rating > input { display: none; } 
            .rating > label:before { 
                margin: 5px;
                font-size: 1.25em;
                 font-family: 'Font Awesome 5 Free';
                display: inline-block;
                content: "\f005";
            }
 
            .rating > .half:before { 
                content: "\f089";
                position: absolute;
            }
 
            .rating > label { 
                color: #ddd; 
                float: right; 
            }
 
            .rating > input:checked ~ label, 
            .rating:not(:checked) > label:hover,  
            .rating:not(:checked) > label:hover ~ label { color: #FFD700;  }
 
            .rating > input:checked + label:hover, 
            .rating > input:checked ~ label:hover,
            .rating > label:hover ~ input:checked ~ label, 
            .rating > input:checked ~ label:hover ~ label { color: #FFED85;  } 
            
    /*-----------------------*/
    
    .rating1 { 
                border: none;
                float: left;
            }
 
            .rating1 > input { display: none; } 
            .rating1 > label:before { 
                margin: 5px;
                font-size: 1.25em;
                 font-family: 'Font Awesome 5 Free';
                display: inline-block;
                content: "\f005";
            }
 
            .rating1 > .half:before { 
                content: "\f089";
                position: absolute;
            }
 
            .rating1 > label { 
                color: #ddd; 
                float: right; 
            }
 
            .rating1 > input:checked ~ label, 
            .rating1:not(:checked) > label:hover,  
            .rating1:not(:checked) > label:hover ~ label { color: #FFD700;  }
 
            .rating1 > input:checked + label:hover, 
            .rating1 > input:checked ~ label:hover,
            .rating1 > label:hover ~ input:checked ~ label, 
            .rating1 > input:checked ~ label:hover ~ label { color: #FFED85;  } 
            
            
            /*-----------------------*/
    
    .rating2 { 
                border: none;
                float: left;
            }
 
            .rating2 > input { display: none; } 
            .rating2 > label:before { 
                margin: 5px;
                font-size: 1.25em;
                font-family: 'Font Awesome 5 Free';
                display: inline-block;
                content: "\f005";
            }
 
            .rating2 > .half:before { 
                content: "\f089";
                position: absolute;
            }
 
            .rating2 > label { 
                color: #ddd; 
                float: right; 
            }
 
            .rating2 > input:checked ~ label, 
            .rating2:not(:checked) > label:hover,  
            .rating2:not(:checked) > label:hover ~ label { color: #FFD700;  }
 
            .rating2 > input:checked + label:hover, 
            .rating2 > input:checked ~ label:hover,
            .rating2 > label:hover ~ input:checked ~ label, 
            .rating2 > input:checked ~ label:hover ~ label { color: #FFED85;  } 
            
            
            
            
        /*-----------------------*/
    
    .rating3 { 
                border: none;
                float: left;
            }
 
            .rating3 > input { display: none; } 
            .rating3 > label:before { 
                margin: 5px;
                font-size: 1.25em;
                font-family: 'Font Awesome 5 Free';
                display: inline-block;
                content: "\f005";
            }
 
            .rating3 > .half:before { 
                content: "\f089";
                position: absolute;
            }
 
            .rating3 > label { 
                color: #ddd; 
                float: right; 
            }
 
            .rating3 > input:checked ~ label, 
            .rating3:not(:checked) > label:hover,  
            .rating3:not(:checked) > label:hover ~ label { color: #FFD700;  }
 
            .rating3 > input:checked + label:hover, 
            .rating3 > input:checked ~ label:hover,
            .rating3 > label:hover ~ input:checked ~ label, 
            .rating3 > input:checked ~ label:hover ~ label { color: #FFED85;  }         
</style>

  <!-- Start Bottom Header -->
        <div class="page-area">
            <div class="breadcumb-overlay"></div>
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="breadcrumb">
                            <div class="section-headline">
                                <h2>Games Details</h2>
                            </div>
                            <ul>
                                <li class="home-bread"><a href="index.php">Home</a></li>
                                <li>Games Details</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END Header -->
        <!-- Stat Game Details Area -->
        <div class="game-details-page bg-color-2 area-padding">
            <div class="container">
                <div class="main-d">
                <div class="row">
                    <!-- Start service page -->
                    <div class="col-md-6 col-sm-6 col-xs-12">
						<div class="single-page">
							<div class="page-img text-center">
								<img src="upload/feature/<?= $game['game_feature_img'];?>" alt="Feature" style="width:100%" class="center-block">
							</div>
						</div>
					</div>
                    <div class="col-md-6 col-sm-6 col-xs-12">
						<div class="product-content text-left">
							<h4 class="product-name"><?= $game['game_title'];?></h4>
							<div class="pro-rating no-rating">
								<?php if($game['game_rating']!=''){ ?>
								<span class="rating-rate"> Rating: <?= $game['game_rating'];?></span>
								<?php $R=$game['game_rating'];
              						$exp=explode('.',$R);

         							$rem=5-$R;
         							$remE=explode('.',$rem);
         
         							for($i=0;$i<$exp[0];$i++)
         							{
          							 ?>                 
           							<a><i class="fa fa-star"></i></a>
            						<?php
         							}
         							if($exp[1]>0)
         							{
           							?>
          
           							<a><i class="fa fa-star-half-alt"></i></a>
           							<?php
         							}

         
         							for($k=0;$k<$remE[0];$k++)
         							{
           							?>
           
           							<a><i class="fa fa-star"></i></a>
            						<?php
         							}
         							}
         							else{
        						 ?>
        						 <span class="rating-rate"> Rating: 0</span>
        						<?php } ?>
							</div>
							<div class="game-price">
								<p>Game Price</p>
								<span>$<?= $game['game_price'];?></span>
							</div>
							<p><?= stripslashes($game['game_desc']);?></p>
                            <?php if(isset($_SESSION['user_id']) && $chk_member>0){ ?>
							<div class="control-btn">
                                <a class="g-control-btn" href="play-game.php?play=<?= $game['game_id'];?>">Play Now</a>
                            </div>
                        <?php } elseif(isset($_SESSION['user_id']) && $chk_member==0){ 
                                if($game['userid']!=$_SESSION['user_id']){
                            ?>
                            <div class="control-btn">
                                <a class="g-control-btn" href="checkout.php?chk=<?= $game['game_id'];?>">Buy Now</a>
                            </div>
                        <?php } } else{ ?>
                            <div class="control-btn">
                                <a class="g-control-btn" href="login.php">Buy Now</a>
                            </div>
                        <?php } ?>
						</div>
						
					</div>
				</div>
            </div>
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                     

                        <div class="tab-pane text-style">
    <div class="main-d" style="margin-top: 30px">
        <div class="">
        <h3 class="mt0 bb1">All Reviews (<?php echo $check2;?>)</h3>
    </div>
    
    
        <?php foreach($showreview as $getreview){ ?>
            <div class="single-review">
        
        <div class="">
            <h4><?php echo $getreview['pr_name'];?> <span class="star-rate"><?php $r=$getreview['pr_rating'];
              $exp=explode('.',$r);
         $rem=5-round($r);
         
         for($i=0;$i<$exp[0];$i++)
         {
           ?>                 
           <i class="fa fa-star" style="color: #f1c40f"></i>
            <?php
         }
         if(isset($exp[1]) && $exp[1]>0)
         {
           ?>
          
           <i class="fa fa-star-half-alt" style="color: #f1c40f"></i>
           <?php
         }
         for($k=0;$k<round($rem);$k++)
         {
           ?>
           
           <i class="fa fa-star" style="color: #ccc"></i>
            <?php
         }
        
        
         
         ?></span><span style="color: #ccc; font-weight: 300;font-size: 14px">(<?php echo number_format($getreview['pr_rating'],1);?>)</span><span class="pull-right1" style="font-weight: 300; font-size: 14px"><?php echo date('d M Y', strtotime($getreview['pr_rating']));?></span></h4>
            <p><?php echo $getreview['pr_review'];?></p>
        </div>
         <div class="clearfix"></div>
    </div>

    <?php } ?>
    
    </div>

                                     <div class="facts main-d" style="margin-top: 30px">
                                      <h3>Write a review </h3>
  
    <form action="" method="post" class="ast_review_form" onsubmit="return checkvalid()">
        <p class="mb0"><label style="color:#fff" class="mb0">Your Rating <span style="color:red">*</span><label></p>
            <div class="block1">
                <div class="starbox small ghosting"><div class="positioner"><div id='demo4' class="rating3">
                    <input class="stars4" type="radio" id="4star53" name="rating4" value="5.0"   />
                    <label class = "full" for="4star53" title="Awesome - 5 stars" ></label>
                    <input class="stars4" type="radio" id="4star4half3" name="rating4" value="4.5"  />
                    <label class="half" for="4star4half3" title="Pretty good - 4.5 stars"></label>
                    <input class="stars4" type="radio" id="4star43" name="rating4" value="4.0"  />
                    <label class ="full" for="4star43" title="Pretty good - 4 stars"></label>
                    <input class="stars4" type="radio" id="4star3half3" name="rating4" value="3.5"  />
                    <label class="half" for="4star3half3" title="Meh - 3.5 stars"></label>
                    <input class="stars4" type="radio" id="4star33" name="rating4" value="3.0" />
                    <label class = "full" for="4star33" title="Meh - 3 stars"></label>
                    <input class="stars4" type="radio" id="4star2half3" name="rating4" value="2.5"  />
                    <label class="half" for="4star2half3" title="Kinda bad - 2.5 stars"></label>
                    <input class="stars4" type="radio" id="4star23" name="rating4" value="2.0" />
                    <label class = "full" for="4star23" title="Kinda bad - 2 stars"></label>
                    <input class="stars4" type="radio" id="4star1half3" name="rating4" value="1.5"  />
                    <label class="half" for="4star1half3" title="Meh - 1.5 stars"></label>
                    <input class="stars4" type="radio" id="4star13" name="rating4" value="1.0"  />
                    <label class = "full" for="4star13" title="Sucks big time - 1 star"></label>
                    <input class="stars4" type="radio" id="4starhalf3" name="rating4" value="0.5"  />
                    <label class="half" for="4starhalf3" title="Sucks big time - 0.5 stars"></label>
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" id="ratingval" value="">
    <div class="form-group">
        <textarea placeholder="Your Review" id="review" name="review" rows="6" class="form-control"></textarea>
    </div>
                                    <?php if(!isset($_SESSION['user_id']))
                                {
                                ?>

                                    <div class="row form-group">
                                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 mb-mr">
                                            <input type="text" placeholder="Your Name" id="nameR" name="name" class="form-control">
                                        </div>  
                                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                            <input type="text" placeholder="Your Email" id="emailR" name="email" class="form-control">
                                        </div>
                                    </div>
                                <?php }else{ ?>
                                    <input type="hidden" placeholder="Name" name="name" value="<?php echo $logindet1['name'];?>" id="nameR">
                                    <input type="hidden" placeholder="Email" name="email" value="<?php echo $logindet1['email'];?>" id="emailR">
                                <?php } ?>
                                    <button type="submit" class="review-btn" name="reviewsubmit">Submit</button> 

                                    <p id="errmsg"></p>                       
                                </form>  
                                 </div> 

                    </div>
                     <?php if(isset($_GET['msg'])){ ?>
                        <div class="row">
                            <div class="col-md-12">
                                <p class="text-center" style="color:#00C700; font-weight:bold"><i class="fa fa-check"></i> <?php echo $_GET['msg'];?></p>
                            </div>
                        </div>
                    <?php } ?>
                    <?php if(isset($_GET['errmsg'])){ ?>
                        <div class="row">
                            <div class="col-md-12">
                                <p class="text-center" style="color:red; font-weight:bold"><i class="fa fa-times"></i> <?php echo $_GET['errmsg'];?></p>
                            </div>
                        </div>
                    <?php } ?>
                    </div>
                </div>
            </div>
            <!-- End main content -->
        </div>
		<!-- End Game Details Area -->
        <div class="games-area bg-color area-padding">
        <div class="container">
         <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12" style="padding-left:30px">
            <h3 class="mt0 bb1">Recent Games</h3>
            </div>
        </div>
                    <?php 
                    $games=$conn->prepare("select * from game order by game_id desc limit 4");
                        $games->execute();
                        $all_games=$games->fetchall();
                        $num=$games->rowcount();
                        ?>
                    <div class="row>">   
                    <div class="all-games ">
                        <!-- single-games end-->
                        <?php 
                        foreach($all_games as $all){ ?>
                        <div class="col-md-3 col-sm-6 col-xs-6">
                            <div class="single-games">
                                <a href="game-details.php?gd=<?= $all['game_id'];?>">
                                <div class="games-img">
                                    <img src="upload/feature/<?= $all['game_feature_img'];?>" alt="">
                                </div></a>
                                <!--<a class="games-btn" href="#">View Details</a> -->
                            </div>
                            <h4 class="text-center myh4" style="background:#d5057f; font-size: 16px"><a href="game-details.php?gd=<?= $all['game_id'];?>"><?php echo $all['game_title'];?></h4> 
                        </div>
                        <?php } ?>
                        <!-- single-games end-->
                    </div>
                </div>
            </div>
        </div>
<?php include 'footer.php'; ?>

<script>
                        $(document).ready(function () {
                            $(".stars4").click(function () {
                                var stsr=$(this).val();
                                
                                   $("#ratingval").val(stsr);  
                                });
});

 function checkvalid()
{
    var fname=$('#nameR').val();
    
    var email=$('#emailR').val();
    var rating=$('#ratingval').val();
    var review=$('#review').val();
        var filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;


        if(rating=='')
    {
        var errmsg="* Please rate this game";
        $('#errmsg').html(errmsg).show();
        return false;
    }
    else if(review=='')
    {
        var errmsg="* Please write a review";
        $('#errmsg').html(errmsg).show();
        return false;
    }
    else if(fname=='')
    {
        var errmsg="* Please enter your name";
        $('#errmsg').html(errmsg).show();
        return false;
    }
    
    else if(email=='')
    {
        var errmsg="* Please enter email";
        $('#errmsg').html(errmsg).show();
        return false;
    }
    else if(!filter.test(email))
{
  $("#errmsg").html("* Please enter valid email").show();
  
        
        return false;
}
    
    else
    {
    
        return true;
    }
    
    
}



 </script>