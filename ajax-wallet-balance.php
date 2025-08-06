<?php include 'config/config.php';

$check = $conn->query("SELECT * FROM users WHERE password = '".md5($_POST['pass'])."' AND user_id = '".$_SESSION['user_id']."' ");
$chk = $check->rowCount();

if($chk > 0){
	echo 1;
}
else{
	echo 2;
}

?>