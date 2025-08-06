<?php require_once 'header.php'; 
if(isset($_SESSION['user_id'])){
	$sqlFol1=$conn->prepare("select * from users where user_id=? ");
	$sqlFol1->execute(array($_SESSION['user_id']));
	$rowS=$sqlFol1->fetch();
    
    $user_game = $conn->prepare("select * from game where userid=? ");
    $user_game->execute(array($rowS['user_id']));
    $user_game = $user_game->rowcount();

    $count_subscribers = $conn->prepare("SELECT * FROM subscribers WHERE subscribed_to=?");
    $count_subscribers->execute(array($rowS['user_id']));
    $count_subscribers = $count_subscribers->rowCount();

    $total_subscriptions = $conn->prepare("SELECT * FROM subscribers WHERE subscribed_by=?");
    $total_subscriptions->execute(array($rowS['user_id']));
    $total_subscriptions = $total_subscriptions->rowCount();
	
 }
 	else{
 		echo '<script>window.location.href="index.php"</script>';

 	}

    if(isset($_POST['save'])){

        $allowedExts=array("png","jpg","jpeg","gif","bmp");
        $allowedVideo=array("mp4");
        $maxsize=2097152;

        $feature_img=$_FILES['feature_img']['name'];
        $feature_img_type=$_FILES['feature_img']['type'];
        $feature_img_size=$_FILES['feature_img']['size'];

        $featureE=end(explode('.', $feature_img));
        $feature_imgsize=getimagesize($_FILES['feature_img']['tmp_name']);

        

        $dressed_video=$_FILES['dressed_video']['name'];
        $dressed_video_type=$_FILES['dressed_video']['type'];
        $dressed_video_size=$_FILES['dressed_video']['size'];

        $dressE=end(explode('.', $dressed_video));

        $removing_clothes=$_FILES['removing_clothes']['name'];
        $removing_clothes_type=$_FILES['removing_clothes']['type'];
        $removing_clothes_size=$_FILES['removing_clothes']['size'];

        $removing_clothesE=end(explode('.', $removing_clothes));

        $topless_video=$_FILES['topless_video']['name'];
        $topless_video_type=$_FILES['topless_video']['type'];
        $topless_video_size=$_FILES['topless_video']['size'];

        $toplessE=end(explode('.', $topless_video));

        $braless_video=$_FILES['braless_video']['name'];
        $braless_video_type=$_FILES['braless_video']['type'];
        $braless_video_size=$_FILES['braless_video']['size'];

        $bralessE=end(explode('.', $braless_video));

        $skirtless_video=$_FILES['skirtless_video']['name'];
        $skirtless_video_type=$_FILES['skirtless_video']['type'];
        $skirtless_video_size=$_FILES['skirtless_video']['size'];

        $skirtlessE=end(explode('.', $skirtless_video));

        

        if($_POST['game_title']==''){
            $errmsg="Please Enter Game Title";
        }
        elseif($feature_img==''){
            $errmsg="Please Upload Feature Image";
        }
        elseif(!in_array($featureE, $allowedExts) || $feature_imgsize==false){
            $errmsg="Please Upload a Valid Feature Image";
        }
        elseif($feature_img_size>$maxsize){
            $errmsg="Feature Image Size is too Large";
        }
        
        elseif($dressed_video==''){
            $errmsg="Please Upload a Dressed Gesture Video";
        }
        elseif(!in_array($dressE, $allowedVideo) || $dressed_video_type!="video/mp4"){
            $errmsg="Please Upload a Valid Video";
        }
        elseif($removing_clothes==''){
            $errmsg="Please Upload a Removing Clothes Video";
        }
        elseif(!in_array($removing_clothesE, $allowedVideo) || $removing_clothes_type!="video/mp4"){
            $errmsg="Please Upload a Valid Video";
        }
        elseif($topless_video==''){
            $errmsg="Please Upload a Topless Gesture Video";
        }
        elseif(!in_array($toplessE, $allowedVideo) || $topless_video_type!="video/mp4"){
            $errmsg="Please Upload a Valid Video";
        }
        elseif($braless_video==''){
            $errmsg="Please Upload a Braless Gesture Video";
        }
        elseif(!in_array($bralessE,$allowedVideo) || $braless_video_type!= "video/mp4"){
            $errmsg="Please Upload a Valid Video";
        }
        elseif($skirtless_video==''){
            $errmsg="Please Upload a Skirtless Gesture Video";
        }
        elseif(!in_array($skirtlessE, $allowedVideo) || $skirtless_video_type!="video/mp4"){
            $errmsg="please Upload a Valid Video";
        }
        elseif($_POST['desc']==''){
            $errmsg="Please Enter Description";
        }
        elseif($_POST['price']==''){
            $errmsg="Please Enter Price";
        }
        else{
            $newnameF=uniqid().'.'.$featureE;
            $pathF='upload/feature/'.$newnameF;
            move_uploaded_file($_FILES['feature_img']['tmp_name'], $pathF);

           

            $newnameD=uniqid().'.'.$dressE;
            $pathD='upload/dressed_gestures/'.$newnameD;
            move_uploaded_file($_FILES['dressed_video']['tmp_name'], $pathD);

            $newnameRemove=uniqid().'.'.$removing_clothesE;
            $pathRemove='upload/removing_clothes/'.$newnameRemove;
            move_uploaded_file($_FILES['removing_clothes']['tmp_name'], $pathRemove);

            $newnameT=uniqid().'.'.$toplessE;
            $pathT='upload/topless_gestures/'.$newnameT;
            move_uploaded_file($_FILES['topless_video']['tmp_name'], $pathT);

            $newnameB=uniqid().'.'.$bralessE;
            $pathB='upload/braless_gestures/'.$newnameB;
            move_uploaded_file($_FILES['braless_video']['tmp_name'], $pathB);

            $newnameSki=uniqid().'.'.$skirtlessE;
            $pathSki='upload/skirtless_gestures/'.$newnameSki;
            move_uploaded_file($_FILES['skirtless_video']['tmp_name'], $pathSki);


            $insert=$conn->prepare("insert into game set game_title=?,userid=?,game_desc=?,game_price=?,game_feature_img=?,dressed_video=?,remove_clothes_video=?,topless_video=?,braless_video=?,skirtless_video=?");
            $insert->execute(array($_POST['game_title'],$_SESSION['user_id'],addslashes($_POST['desc']),$_POST['price'],$newnameF,$newnameD,$newnameRemove,$newnameT,$newnameB,$newnameSki));
            if($insert){
                echo '<script>window.location.href="index.php"</script>';
            }
            else{
                $msg1="Not Added";
            }
        }

    }
 
?>
<style>
  
   .text-gold{color: #fff;}
   .btn-secondary{background: #1E1D32;border: 1px solid #1E1D32;color: #fff;padding: 8px 30px;border-radius: 18px;}
   .btn-secondary:hover{color: #fff;}
   .wrap i{background: #1E1D32;border-radius: 50%; color: #fff;padding: 10px;}
</style>
<?php include('user-cover.php');?>
<?php include 'user-profile-details.php'; ?>
        <!-- END Header -->
        <div class="games-area bg-color area-padding" >
	<div class="container">
		<div class="row">
			
				<?php include('user-sidebar.php');?>
			
			<div class="col-lg-9 col-md-9 col-sm-12 col-xs-12 main-d" >
				<div class="row">
				
				

					<?php if(isset($errmsg))
				{
					?>
		<p style="color:red; font-weight:bold;" align="center">* <?php echo $errmsg;?></p>
				<?php
			}
					 if(isset($msg1))
				{
					?>
		<p style="color:red; font-weight:bold" align="center"><i class="fa fa-times"></i> 
			<?php echo $msg1;?>
		</p>
				<?php
                }

				if(isset($_GET['sucmsg']))
				{
					?>
		<p style="color:#00C700; font-weight:bold" align="center"><i class="fa fa-check"></i>
			<?php echo $_GET['sucmsg'];?>
		</p>
					<?php
				}
               ?>
<div class="col-md-12">
      <h3 style="border-bottom:1px solid #d5057f; margin-top:0px;color:#d5057f">Create Game</h3>
    </div>
  </div>
    <div class="">
	<form method="post" onsubmit="return checkvalidityC()" enctype="multipart/form-data">
      <div class="row">
        <div class="col-md-12">
    <div class="form-group">
    <label for="exampleInputEmail1" class="text-gold">Game Title</label>
    <input type="text" name="game_title" class="form-control" id="game_title" required="required"/>
    </div>
    <div class="form-group">
        <label for="exampleInputEmail1" class="text-gold">Game Feature Image</label>
        <input type="file" name="feature_img" required="required" />
    </div>
    <!--<div class="form-group ">
    <label for="exampleInputEmail1" class="text-gold">Rock Image Upload </label>
    <input type="file" name="rock_file" class="rock" id="rock_file" required="required" />
    </div>
    <div class="form-group ">
    <label for="exampleInputEmail1" class="text-gold">Paper Image Upload </label>
    <input type="file" name="paper_file" class="paper" id="paper_file" required="required" />
    </div>
    <div class="form-group ">
    	<label for="exampleInputEmail1" class="text-gold">Scissors Image Upload </label>
    	<input type="file" class="scissors" name="scissors_file" id="scissors_file" required="required" />
    </div> -->
    <div class="form-group">
    	<label for="exampleInputEmail1" class="text-gold">Dressed Gestures Video Upload</label>
    	<input type="file" name="dressed_video" id="dressed_video" required="required" />
    </div>
    <div class="form-group">
    	<label for="exampleInputEmail1" class="text-gold">Removing Clothes Video Upload</label>
    	<input type="file" name="removing_clothes" id="removing_clothes" required="required" />
    </div>
    <div class="form-group">
    	<label for="exampleInputEmail1" class="text-gold">Topless Gestures Video Upload</label>
    	<input type="file" name="topless_video" id="topless_video" required="required" />
    </div>
    <div class="form-group">
    	<label for="exampleInputEmail1" class="text-gold">Braless Gestures Video Upload</label>
    	<input type="file" name="braless_video" id="braless_video" required="required" />
    </div>
    <div class="form-group">
    	<label for="exampleInputEmail1" class="text-gold">Skirtless Gestures Video Upload</label>
    	<input type="file" name="skirtless_video" id="skirtless_video" required="required" />
    </div>
    <div class="form-group">
    	<label for="exampleInputEmail1" class="text-gold">Enter Description</label>
    	<textarea class="form-control" name="desc" id="desc" required="required" ></textarea>
    </div>
    <div class="form-group">
    	<label for="exampleInputEmail1" class="text-gold">Enter Price</label>
    	<input type="text" class="form-control" name="price" id="price" required="required">
    </div>
    </div>
  </div>
    
     
    <div class="col-md-12">
    <button type="submit" name="save" class="g-control-btn">Save </button>
  </div>
  <div class="col-md-12">
    <p style="color:red" id="errmsg"></p>
  </div>
    
    </form>
  </div>
							</div>
					
				</div>
			
				
						</div>
					</div>
				</div>
			
		</div>
	</div>
</div>
<?php require_once 'footer.php';?>

<script>
    function checkvalidityC(){
        if($('#game_title').val().trim()==''){
            $('#errmsg').html('* Please Enter Game Title');
            return false;
        }
        else if($('#desc').val()==''){
            $('#errmsg').html("* Please Enter Game Description");
            return false;
        }
        else if($('#price').val()==''){
            $('#errmsg').html('* Please Enter Price');
            return false;
        }
        else{
            return true;
        }
    }
</script>