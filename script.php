<?php include 'config/config.php'; 

if(isset($_POST['sign']))
{
$user=$_POST['inputemail'];
$pwd=$_POST['inputpwd'];



$selectcust=$conn->prepare("select * from users where (email=? or username=?) and password=? and status=?");
$selectcust->execute(array($user,$user,md5($pwd),1));
$logindet=$selectcust->fetch();
$count=$selectcust->rowCount();



  if($count==1){
  	$_SESSION['user_id'] = $logindet['user_id'];
    $_SESSION['usertype'] = $logindet['usertype'];
      $_SESSION['user_name'] = $logindet['name'];
      $_SESSION['user_email']=$logindet['email'];
    //setcookie("user_id",$logindet['user_id'] , time()+3600, "/","", 0);
     $update=$conn->prepare("update users set lastlogin=? where user_id=?");
     $update->execute(array(date('Y-m-d H:i:s'),$logindet['user_id']));
     if($logindet['usertype']==2){
    echo '<script>window.location.href="dashboard.php"</script>';
  }else
  {

    echo '<script>window.location.href="my-account.php"</script>';
  }
  }

else
{
  echo '<script>window.location.href="login.php?msg=* User does not exist"</script>';
}
}
?>