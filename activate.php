<?php include 'config/config.php'; 


$update = $conn->prepare("UPDATE users SET status=? WHERE user_id=?");
$update->execute(array(1,$_GET['a']));

echo '<script>window.location.href="login.php"</script>';


?>