<?php

if(isset($_POST['change_img'])){


  $logo = $_FILES['user_img']['name'];
  $logo_size = $_FILES['user_img']['size'];
  $logo_type = $_FILES['user_img']['type'];

  $allowedExts1=array("png","jpg","jpeg","gif");
      $maxsize1=2097152;

  $exp_logo = end(explode('.', $logo));
  if($_FILES['user_img']['name']!=''){
  $logosize = getimagesize($_FILES['user_img']['tmp_name']);
}
  if(empty($_FILES['user_img']['name'])){
  	echo '<script>alert("Please upload your image")</script>';
  }
  elseif(!in_array($exp_logo, $allowedExts1) || $logosize==false){
    echo '<script>alert("Please upload a valid image")</script>';
  }
  elseif($logo_size > $maxsize1){
    echo '<script>alert("Image size is too large")</script>';
  }
  else{
    $newlogo = uniqid().'.'.$exp_logo;
  $logo_path = "upload/user/".$newlogo;
  move_uploaded_file($_FILES['user_img']['tmp_name'], $logo_path);

  $insert_logo = $conn->prepare("update users set image=? where user_id=?");
  $insert_logo->execute(array($newlogo,$_SESSION['user_id']));

  print('<script>window.location.href="my-account.php"</script>');
  }



}

?>

<style>
  .profile-details{padding: 80px 0 0 0; background: #12111e; border-bottom: 3px solid #d5057f;}
.profilediv p,a{color: #fff;}
a:hover{color: #fff}
.profilediv p span{background: #d5057f; padding: 10px; font-size: 20px;display: block; width: 207px; margin: 0 auto;}
.profile-photo input{position: absolute; top: -38px;left: 497px; z-index: 1; opacity: 0; cursor: pointer;}
.profile-photo p{position: absolute; top: -38px;left: 577px;background:rgba(0, 0, 0, 0.3);}
.profiletabs{width: 294px;}

@media(max-width: 767px){
  .profile-photo input{position: relative;top: -53px;left: 92px;display: inline;width: 154px;}
  .profile-photo p{position: relative;top: -77px;left: 154px;background: none; display: inline;}
  .profilediv{margin-top: -53px;}
}

</style>


<div class="profile-details">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-xs-12 col-sm-12" >
  <?php if($rowS['image']!=''){ ?>
            <div class="form-group">
            <img id="previewImg" src="upload/user/<?= $rowS['image'];?>" style="height:150px;width:150px; margin-top: -150px;border:3px solid #d5057f" class="img-circle center-block">
            </div>
            <?php } else{ ?>
            <div class="form-group">
            <img src="img/avatar.png" style="height:150px;width:150px;margin-top: -150px; border:3px solid #d5057f" class="img-circle center-block">
            </div>
            <?php } ?>
            <div class="profile-photo">
              <form method="post" id="imageform" action="" enctype="multipart/form-data">
                <input type="file" name="profileUpload" id="profileUpload"/>
              </form>
              <p><i class="fa fa-camera" style="color:#d5057f; cursor: pointer; "></i></p>
            </div>
            <div class="profilediv">
              <p><?= $rowS['name'];?></p>
              <p>@<?= $rowS['username'];?></p>
             
              <p class="lastlogin">Last Login: <?= date('h:i A d M Y',strtotime($rowS['lastlogin']));?></p>
              <p>Games <span style="background:#d5057f; padding: 3px;border-radius: 100%;width: 25px;height: 25px;display: inline-block;
    line-height: 20px;"><?= $user_game;?></p>
             
            </div>
</div>
</div>
</div>
</div>