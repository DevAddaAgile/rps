<?php include 'header.php';
if(isset($_SESSION['user_id'])){
    $edit=$conn->prepare("select * from game where game_id=?");
    $edit->execute(array($_GET['edit']));
    $game=$edit->fetch();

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

    if(isset($_POST['edit'])){

        
        if($_FILES['feature_img']['name']!=''){

            $allowedExtsF=array("png","jpg","jpeg","gif","bmp");
            $maxsize1=2097152;

            $feature_img=$_FILES['feature_img']['name'];
            $feature_img_type=$_FILES['feature_img']['type'];
            $feature_img_size=$_FILES['feature_img']['size'];

            $featureE=end(explode('.', $feature_img));
            $feature_imgsize=getimagesize($_FILES['feature_img']['tmp_name']);

            if(!in_array($featureE, $allowedExtsF) || $feature_imgsize==false){
                $errmsg="Please Upload a Valid Feature Image";
            }
            elseif($feature_img_size>$maxsize1){
                $errmsg="Feature Image Size is too Large";
            }
            else{
                $newnameF=uniqid().'.'.$featureE;
                $pathF='upload/feature/'.$newnameF;
                move_uploaded_file($_FILES['feature_img']['tmp_name'], $pathF);

                $update=$conn->prepare("update game set game_feature_img=? where game_id=?");
                $update->execute(array($newnameF,$_GET['edit']));
            }
        }
        
        if($_FILES['dressed_video']['name']!=''){

            $allowedVideoD=array("mp4");

            $dressed_video=$_FILES['dressed_video']['name'];
            $dressed_video_type=$_FILES['dressed_video']['type'];
            $dressed_video_size=$_FILES['dressed_video']['size'];

            $dressE=end(explode('.', $dressed_video));

            if(!in_array($dressE, $allowedVideoD) || $dressed_video_type!="video/mp4"){
                $errmsg="Please Upload a Valid Video";
            }
            else{
                $newnameD=uniqid().'.'.$dressE;
                $pathD='upload/dressed_gestures/'.$newnameD;
                move_uploaded_file($_FILES['dressed_video']['tmp_name'], $pathD);

                $update4=$conn->prepare("update game set dressed_video=? where game_id=?");
                $update4->execute(array($newnameD,$_GET['edit']));
            }
        }
        if($_FILES['removing_clothes']['name']!=''){

            $allowedVideoRemove=array("mp4");

            $removing_clothes=$_FILES['removing_clothes']['name'];
            $removing_clothes_type=$_FILES['removing_clothes']['type'];
            $removing_clothes_size=$_FILES['removing_clothes']['size'];

            $removing_clothesE=end(explode('.', $removing_clothes));

            if(!in_array($removing_clothesE, $allowedVideoRemove) || $removing_clothes_type!="video/mp4"){
                $errmsg="Please Upload a Valid Video";
            }
            else{
                $newnameRemove=uniqid().'.'.$removing_clothesE;
                $pathRemove='upload/removing_clothes/'.$newnameRemove;
                move_uploaded_file($_FILES['removing_clothes']['tmp_name'], $pathRemove);

                $update5=$conn->prepare("update game set remove_clothes_video=? where game_id=?");
                $update5->execute(array($newnameRemove,$_GET['edit']));
            }
        }
        if($_FILES['topless_video']['name']!=''){

            $allowedVideoT=array("mp4");

            $topless_video=$_FILES['topless_video']['name'];
            $topless_video_type=$_FILES['topless_video']['type'];
            $topless_video_size=$_FILES['topless_video']['size'];

            $toplessE=end(explode('.', $topless_video));

            if(!in_array($toplessE, $allowedVideoT) || $topless_video_type!="video/mp4"){
                $errmsg="Please Upload a Valid Video";
            }
            else{
                $newnameT=uniqid().'.'.$toplessE;
                $pathT='upload/topless_gestures/'.$newnameT;
                move_uploaded_file($_FILES['topless_video']['tmp_name'], $pathT);

                $update6=$conn->prepare("update game set topless_video=? where game_id=?");
                $update6->execute(array($newnameT,$_GET['edit']));
            }
        }
        if($_FILES['braless_video']['name']!=''){

            $allowedVideoB=array("mp4");

            $braless_video=$_FILES['braless_video']['name'];
            $braless_video_type=$_FILES['braless_video']['type'];
            $braless_video_size=$_FILES['braless_video']['size'];

            $bralessE=end(explode('.', $braless_video));

            if(!in_array($bralessE,$allowedVideoB) || $braless_video_type!= "video/mp4"){
                $errmsg="Please Upload a Valid Video";
            }
            else{
                $newnameB=uniqid().'.'.$bralessE;
                $pathB='upload/braless_gestures/'.$newnameB;
                move_uploaded_file($_FILES['braless_video']['tmp_name'], $pathB);

                $update7=$conn->prepare("update game set braless_video=? where game_id=?");
                $update7->execute(array($newnameB,$_GET['edit']));
            }
        }
        if($_FILES['skirtless_video']['name']!=''){

            $allowedVideoSki=array("mp4");

            $skirtless_video=$_FILES['skirtless_video']['name'];
            $skirtless_video_type=$_FILES['skirtless_video']['type'];
            $skirtless_video_size=$_FILES['skirtless_video']['size'];

            $skirtlessE=end(explode('.', $skirtless_video));

            if(!in_array($skirtlessE, $allowedVideoSki) || $skirtless_video_type!="video/mp4"){
                $errmsg="please Upload a Valid Video";
            }
            else{
                $newnameSki=uniqid().'.'.$skirtlessE;
                $pathSki='upload/skirtless_gestures/'.$newnameSki;
                move_uploaded_file($_FILES['skirtless_video']['tmp_name'], $pathSki);

                $update8=$conn->prepare("update game set skirtless_video=? where game_id=?");
                $update8->execute(array($newnameSki,$_GET['edit']));
            }
        }
        if($_POST['game_title']==''){
            $errmsg="Please Enter Game Title";
        }
        elseif($_POST['desc']==''){
            $errmsg="Please Enter Description";
        }
        elseif($_POST['price']==''){
            $errmsg="Please Enter Price";
        }
        else{
            $u=$conn->prepare("update game set game_title=?,game_desc=?,game_price=? where game_id=?");
            $u->execute(array($_POST['game_title'],addslashes($_POST['desc']),$_POST['price'],$_GET['edit']));
        }
         print('<script>window.location.href="my-games.php?sucmsg=Game Updated Successfully"</script>');
    }

}
else{
    print('<script>window.location.href="index.php"</script>');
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
      <h3 style="border-bottom:1px solid #fff; margin-top:0px;color:#fff">Edit Game</h3>
    </div>
  </div>
    <div class="">
    <form method="post" onsubmit="return checkvalidityC()" enctype="multipart/form-data">
      <div class="row">
        <div class="col-md-12">
    <div class="form-group">
    <label for="exampleInputEmail1" class="text-gold">Game Title</label>
    <input type="text" name="game_title" class="form-control" value="<?= $game['game_title'];?>" id="game_title" required="required"/>
    </div>
    <div class="form-group">
        <label for="exampleInputEmail1" class="text-gold">Game Feature Image</label>
        <input type="file" name="feature_img" />
    </div>
    <div>
        <img src="upload/feature/<?= $game['game_feature_img'];?>" alt="Feature" height="100" width="100">
    </div>
    
    <div class="form-group">
        <label for="exampleInputEmail1" class="text-gold">Dressed Gestures Video Upload</label>
        <input type="file" name="dressed_video" id="dressed_video" />
    </div>
    <div>
        <video src="upload/dressed_gestures/<?= $game['dressed_video'];?>" autobuffer autoloop loop controls height="200" width="200"></video>
    </div>
    <div class="form-group">
        <label for="exampleInputEmail1" class="text-gold">Removing Clothes Video Upload</label>
        <input type="file" name="removing_clothes" id="removing_clothes" />
    </div>
    <div>
        <video src="upload/removing_clothes/<?= $game['remove_clothes_video'];?>" autobuffer autoloop loop controls height="200" width="200"></video>
    </div>
    <div class="form-group">
        <label for="exampleInputEmail1" class="text-gold">Topless Gestures Video Upload</label>
        <input type="file" name="topless_video" id="topless_video" />
    </div>
    <div>
        <video src="upload/topless_gestures/<?= $game['topless_video'];?>" autobuffer autoloop loop controls height="200" width="200"></video>
    </div>
    <div class="form-group">
        <label for="exampleInputEmail1" class="text-gold">Braless Gestures Video Upload</label>
        <input type="file" name="braless_video" id="braless_video" />
    </div>
    <div>
        <video src="upload/braless_gestures/<?= $game['braless_video'];?>" autobuffer autoloop loop controls height="200" width="200"></video>
    </div>
    <div class="form-group">
        <label for="exampleInputEmail1" class="text-gold">Skirtless Gestures Video Upload</label>
        <input type="file" name="skirtless_video" id="skirtless_video"  />
    </div>
    <div>
        <video src="upload/skirtless_gestures/<?= $game['skirtless_video'];?>" autobuffer autoloop loop controls height="200" width="200"></video>
    </div>
    <div class="form-group">
        <label for="exampleInputEmail1" class="text-gold">Enter Description</label>
        <textarea class="form-control" name="desc" id="desc" required="required" ><?= stripslashes($game['game_desc']);?></textarea>
    </div>
    <div class="form-group">
        <label for="exampleInputEmail1" class="text-gold">Enter Price</label>
        <input type="text" class="form-control" name="price" value="<?php print($game['game_price']);?>" id="price" required="required">
    </div>
    </div>
  </div>
    
     
    <div class="col-md-12">
    <button type="submit" name="edit" class="g-control-btn">Edit</button>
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
        <?php include 'footer.php';?>