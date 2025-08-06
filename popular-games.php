<?php include 'header.php'; 

$all_games=$conn->prepare("select * from game order by game_rating desc");
$all_games->execute();
$games=$all_games->fetchall();
$num=$all_games->rowcount();

?>
<!-- Start Bottom Header -->
        <div class="page-area">
            <div class="breadcumb-overlay"></div>
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="breadcrumb">
                            <div class="section-headline">
                                <h2>Popular Games</h2>
                            </div>
                            <ul>
                                <li class="home-bread"><a href="index.php">Home</a></li>
                                <li>Popular Games</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END Header -->
         <!-- Start Games Area -->
        <div class="games-area bg-color area-padding">
            <div class="container">
               <div class="row">
					<div class="all-games">
                        <!-- single-games end-->
                        <?php foreach($games as $all){ ?>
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
        <!-- Games area End -->
<?php include 'footer.php'; ?>